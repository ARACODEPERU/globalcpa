<?php

namespace Modules\Academic\Services;

use Illuminate\Support\Collection;
use Modules\Academic\Entities\AcaCapRegistration;
use Modules\Academic\Entities\AcaContent;
use Modules\Academic\Entities\AcaCourse;
use Modules\Academic\Entities\AcaStudentHistory;

/**
 * Fuente unica del progreso de un curso.
 *
 * Solo cuentan los contenidos "habilitados y presentes":
 *   - presentes: el contenido existe. Las visitas a contenidos eliminados que
 *     quedaron en aca_student_histories ya no inflan el avance.
 *   - habilitados: el alumno puede verlo con las mismas reglas de la pantalla
 *     del modulo. Un Zoom/Webinar que su plan no incluye no puede completarse.
 *   - los examenes (is_file = 4) no cuentan: se aprueban por separado.
 *
 * Antes la tarjeta del curso sumaba todos los contenidos mientras el modulo
 * solo contaba los visibles, por eso un modulo podia verse al 100% y la
 * tarjeta mostrar, por ejemplo, "Progreso: 6/7 contenidos".
 */
class CourseProgressService
{
    /**
     * Contexto de acceso ya resuelto por curso/alumno.
     *
     * @var array<string, array{permissions: array<string, bool>, is_matriculated: bool, is_specialization: bool, can_see_all: bool}>
     */
    private array $contextCache = [];

    /** @var array<int, array<string, bool>> */
    private array $permissionsCache = [];

    /**
     * Progreso de un curso para un alumno.
     *
     * @return array{total: int, viewed: int, percent: int}
     */
    public function forCourse(AcaCourse $course, ?int $studentId, ?int $personId, bool $canSeeAll = false): array
    {
        $contents = $this->countableContentsForCourse($course, $studentId, $canSeeAll);
        $total = $contents->count();
        $viewed = ($personId && $total > 0)
            ? $this->viewedCount($personId, (int) $course->id, $contents)
            : 0;

        return $this->summary($viewed, $total);
    }

    /**
     * Progreso de varios cursos con una sola consulta al historial.
     *
     * @param  Collection<int, AcaCourse>  $courses
     * @return array<int, array{total: int, viewed: int, percent: int}>
     */
    public function forCourses(Collection $courses, ?int $studentId, ?int $personId, bool $canSeeAll = false): array
    {
        $courseIds = $courses->pluck('id')->map(fn ($id) => (int) $id)->unique()->values()->all();

        $viewedIdsByCourse = [];
        if ($personId && $courseIds !== []) {
            $rows = AcaStudentHistory::query()
                ->where('person_id', $personId)
                ->whereIn('course_id', $courseIds)
                ->select('course_id', 'content_id')
                ->distinct()
                ->get();

            foreach ($rows as $row) {
                $viewedIdsByCourse[(int) $row->course_id][(int) $row->content_id] = true;
            }
        }

        $result = [];
        foreach ($courses as $course) {
            $contents = $this->countableContentsForCourse($course, $studentId, $canSeeAll);
            $total = $contents->count();
            $viewed = 0;

            if ($total > 0) {
                $viewedIds = $viewedIdsByCourse[(int) $course->id] ?? [];
                $viewed = $contents
                    ->filter(fn (AcaContent $content) => isset($viewedIds[(int) $content->id]))
                    ->count();
            }

            $result[(int) $course->id] = $this->summary($viewed, $total);
        }

        return $result;
    }

    /**
     * Contenidos del curso que cuentan para el progreso.
     *
     * @return Collection<int, AcaContent>
     */
    public function countableContentsForCourse(AcaCourse $course, ?int $studentId, bool $canSeeAll = false): Collection
    {
        if (! $course->relationLoaded('modules')) {
            $course->load('modules.themes.contents');
        }

        $contents = $course->modules->flatMap(
            fn ($module) => $module->themes->flatMap(fn ($theme) => $theme->contents)
        );

        return $this->countableContents($contents, $course, $studentId, $canSeeAll);
    }

    /**
     * Filtra una coleccion de contenidos (de un curso o de un tema) dejando los
     * que cuentan para el progreso del alumno.
     *
     * @param  Collection<int, AcaContent>  $contents
     * @return Collection<int, AcaContent>
     */
    public function countableContents(Collection $contents, AcaCourse $course, ?int $studentId, bool $canSeeAll = false): Collection
    {
        $context = $this->contextForCourse($course, $studentId, $canSeeAll);

        return $contents
            ->reject(fn (AcaContent $content) => (int) $content->is_file === 4)
            ->filter(fn (AcaContent $content) => $this->canSeeContent($content, $context))
            ->values();
    }

    /**
     * Cuenta los contenidos vistos entre los que cuentan para el progreso.
     * Una visita a un contenido eliminado no suma.
     *
     * @param  Collection<int, AcaContent>  $contents
     */
    public function viewedCount(int $personId, int $courseId, Collection $contents): int
    {
        $ids = $contents->pluck('id')->map(fn ($id) => (int) $id)->unique()->values()->all();

        if ($ids === []) {
            return 0;
        }

        return (int) AcaStudentHistory::query()
            ->where('person_id', $personId)
            ->where('course_id', $courseId)
            ->whereIn('content_id', $ids)
            ->distinct('content_id')
            ->count('content_id');
    }

    /**
     * @return array{total: int, viewed: int, percent: int}
     */
    public function summary(int $viewed, int $total): array
    {
        $viewed = $total > 0 ? min($viewed, $total) : 0;

        return [
            'total' => $total,
            'viewed' => $viewed,
            'percent' => $total > 0 ? min(100, (int) round(($viewed / $total) * 100)) : 0,
        ];
    }

    /**
     * Mismas reglas de visibilidad que aplica la pantalla del modulo.
     *
     * @param  array{permissions: array<string, bool>, is_matriculated: bool, is_specialization: bool, can_see_all: bool}  $context
     */
    public function canSeeContent(AcaContent $content, array $context): bool
    {
        if ($context['can_see_all']) {
            return true;
        }

        $isFile = (int) $content->is_file;

        // Zoom/Meet (is_file = 3): en Programas de Especializacion solo lo ven
        // los matriculados o las suscripciones con el permiso habilitado.
        if ($isFile === 3) {
            if ($context['is_specialization']
                && ! $context['is_matriculated']
                && ! ($context['permissions'][SubscriptionContentPermissions::CAN_VIEW_SPECIALIZATION_ZOOMS] ?? false)
            ) {
                return false;
            }

            return true;
        }

        // Webinars (is_file = 5): los matriculados no los ven (tienen el Zoom
        // en vivo) y en Programas de Especializacion dependen del permiso.
        if ($isFile === 5) {
            if ($context['is_matriculated']) {
                return false;
            }

            if ($context['is_specialization']) {
                return (bool) ($context['permissions'][SubscriptionContentPermissions::CAN_VIEW_SPECIALIZATION_WEBINARS] ?? false);
            }

            return true;
        }

        // Todo lo demas (videos, PDFs, links, examenes) se rige por el total.
        return true;
    }

    /**
     * @return array{permissions: array<string, bool>, is_matriculated: bool, is_specialization: bool, can_see_all: bool}
     */
    private function contextForCourse(AcaCourse $course, ?int $studentId, bool $canSeeAll): array
    {
        $key = ($studentId ?? 0).':'.(int) $course->id.':'.(int) $canSeeAll;

        if (isset($this->contextCache[$key])) {
            return $this->contextCache[$key];
        }

        $studentKey = $studentId ?? 0;
        if (! isset($this->permissionsCache[$studentKey])) {
            $this->permissionsCache[$studentKey] = SubscriptionContentPermissions::forStudent($studentId);
        }

        return $this->contextCache[$key] = [
            'permissions' => $this->permissionsCache[$studentKey],
            'is_matriculated' => $studentId
                ? AcaCapRegistration::where('student_id', $studentId)
                    ->where('course_id', $course->id)
                    ->exists()
                : false,
            'is_specialization' => SubscriptionContentPermissions::isSpecializationCourse($course->type_description),
            'can_see_all' => $canSeeAll,
        ];
    }
}
