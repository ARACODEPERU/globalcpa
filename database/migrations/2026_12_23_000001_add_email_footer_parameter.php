<?php

use App\Models\Parameter;
use App\Support\EmailFooter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea el parámetro del sistema con el footer que se agrega al final de
     * todas las plantillas de correo del módulo Emails.
     *
     * El código sigue la numeración del grupo PS: usa el siguiente número
     * libre y, si todavía no existe ningún parámetro PS, empieza con PS-00001.
     * El valor admite HTML y se guarda sin escapar (ver EmailFooter::isRawCode).
     */
    public function up(): void
    {
        if (! Schema::hasTable('parameters')) {
            return;
        }

        $existentes = Parameter::query()
            ->where('parameter_code', 'like', EmailFooter::PREFIX . '%')
            ->get();

        if ($existentes->contains('description', EmailFooter::DESCRIPTION)) {
            return;
        }

        $mayor = 0;

        foreach ($existentes as $parametro) {
            if (preg_match('/^PS-?(\d+)$/i', trim((string) $parametro->parameter_code), $coincidencias)) {
                $mayor = max($mayor, (int) $coincidencias[1]);
            }
        }

        $codigo = EmailFooter::PREFIX . str_pad((string) ($mayor + 1), 5, '0', STR_PAD_LEFT);

        if (Parameter::where('parameter_code', $codigo)->exists()) {
            return;
        }

        Parameter::create([
            'parameter_code' => $codigo,
            'description' => EmailFooter::DESCRIPTION,
            'control_type' => 'tx',
            'json_query_data' => null,
            'value_default' => EmailFooter::DEFAULT_VALUE,
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('parameters')) {
            return;
        }

        Parameter::where('parameter_code', 'like', EmailFooter::PREFIX . '%')
            ->where('description', EmailFooter::DESCRIPTION)
            ->delete();
    }
};
