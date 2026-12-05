<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Modules\Blog\Entities\BlogArticle;
use Modules\Blog\Entities\BlogCategory;

class BlogArticlesDemoSeeder extends Seeder
{
    public function run(): void
    {
        $tributacion = BlogCategory::firstOrCreate(
            ['description' => 'Tributación'],
            ['status' => true]
        );

        $niif = BlogCategory::firstOrCreate(
            ['description' => 'NIIF de Contabilidad'],
            ['status' => true]
        );

        $laboral = BlogCategory::firstOrCreate(
            ['description' => 'Legislación Laboral'],
            ['status' => true]
        );

        $articles = [
            [
                'title' => 'Guía práctica para la presentación de estados financieros',
                'url' => 'guia-practica-para-la-presentacion-de-estados-financieros',
                'category_id' => $niif->id,
                'imagen' => 'blog/estados-financieros.svg',
                'created_at' => '2026-11-15 09:00:00',
                'short_description' => 'Guía práctica para elaborar y presentar estados financieros según NIIF: 17 puntos clave con ejemplos de situación financiera, resultados y flujo de efectivo.',
                'content_text' => '<p>La presentación de los estados financieros es el cierre natural de todo el proceso contable y, a la vez, el documento que más se lee fuera de la empresa: bancos, inversionistas, SUNAT y socios toman decisiones con esa información.</p><p>Esta guía repasa los 17 puntos que la práctica ha demostrado críticos: la identificación de la entidad y del periodo, la base de preparación, la clasificación corriente y no corriente, la compensación de partidas y la consistencia con las notas.</p><p>Incluye ejemplos de estado de situación financiera, estado de resultados integrales y estado de flujos de efectivo, junto con una lista de verificación para revisar el juego completo de estados antes de firmarlos.</p>',
            ],
            [
                'title' => 'NIIF 15 – Activos contractuales y pasivos contractuales',
                'url' => 'niif-15-activos-contractuales-y-pasivos-contractuales',
                'category_id' => $niif->id,
                'imagen' => 'blog/niif-15.svg',
                'created_at' => '2026-09-15 09:00:00',
                'short_description' => 'La NIIF 15 es una norma compleja. Desde su introducción, ACCA ha identificado confusión en su tratamiento contable, especialmente en los activos y pasivos contractuales.',
                'content_text' => '<p>La NIIF 15 es una norma compleja. Desde su introducción, ACCA ha identificado confusión en su tratamiento contable, especialmente cuando el contrato con el cliente genera saldos que no encajan en las cuentas por cobrar tradicionales.</p><p>Un activo contractual nace cuando la entidad ha transferido bienes o servicios y su derecho a la contraprestación está condicionado a algo distinto del paso del tiempo, por ejemplo la aceptación del cliente o el cumplimiento de un hito.</p><p>El pasivo contractual, en cambio, aparece cuando la entidad recibe el pago antes de transferir el bien o servicio. La diferencia con una cuenta por cobrar es el momento en que el derecho se vuelve incondicional.</p>',
            ],
            [
                'title' => 'NIIF 5: Activos no corrientes mantenidos para la venta y operaciones discontinuadas',
                'url' => 'niif-5-activos-no-corrientes-mantenidos-para-la-venta',
                'category_id' => $niif->id,
                'imagen' => 'blog/niif-5.svg',
                'created_at' => '2026-09-15 10:00:00',
                'short_description' => 'Cuándo un activo pasa a clasificarse como mantenido para la venta, cómo se mide a la baja de su valor en libros y qué exige la norma para las operaciones discontinuadas.',
                'content_text' => '<p>La NIIF 5 exige clasificar un activo no corriente como mantenido para la venta cuando su importe en libros se recuperará principalmente a través de una transacción de venta y no mediante su uso continuado.</p><p>Para ello el activo debe estar disponible en sus condiciones actuales y la venta debe ser altamente probable, con un plan de la dirección, un precio razonable y un plazo esperado de doce meses.</p><p>Desde ese momento la entidad deja de depreciar el activo, lo mide al menor entre su importe en libros y su valor razonable menos costos de venta, y presenta por separado el resultado de las operaciones discontinuadas.</p>',
            ],
            [
                'title' => 'NIIF 18 Presentación y revelación en los estados financieros.',
                'url' => 'niif-18-presentacion-y-revelacion-en-los-estados-financieros',
                'category_id' => $niif->id,
                'imagen' => 'blog/niif-18.svg',
                'created_at' => '2026-09-14 09:00:00',
                'short_description' => 'La NIIF 18 reemplaza a la NIC 1 y reorganiza el estado de resultados en cinco categorías. Revisamos los cambios que impactan la presentación y las revelaciones.',
                'content_text' => '<p>La NIIF 18 reemplaza a la NIC 1 y redefine cómo se presenta la información financiera: introduce categorías obligatorias en el estado de resultados y refuerza la disciplina de las revelaciones.</p><p>Los ingresos y gastos se agrupan en operativos, de inversión, de financiación, impuestos y operaciones discontinuadas, con partidas y subtotales definidos por la norma.</p><p>La norma es aplicable a los periodos que comiencen a partir del 1 de enero de 2027, con aplicación retroactiva, por lo que conviene revisar desde ahora los sistemas de reporte y las políticas de presentación.</p>',
            ],
        ];

        foreach ($articles as $data) {
            $article = BlogArticle::firstOrNew(['url' => $data['url']]);
            $article->fill([
                'title' => $data['title'],
                'short_description' => $data['short_description'],
                'content_text' => $data['content_text'],
                'imagen' => $data['imagen'],
                'category_id' => $data['category_id'],
                'status' => true,
                'views' => $article->views ?? 0,
                'likes' => $article->likes ?? 0,
            ]);
            $article->created_at = Carbon::parse($data['created_at']);
            $article->updated_at = Carbon::parse($data['created_at']);
            $article->save();
        }
    }
}
