<?php

namespace App\Support;

use App\Models\Parameter;
use Illuminate\Support\Facades\Schema;

/**
 * Footer institucional que se agrega al final de los correos.
 *
 * El texto (o código HTML) se guarda en un parámetro del sistema con prefijo
 * PS- (PS-00001, PS-00002...). La migración crea el parámetro con el siguiente
 * número libre. Si el parámetro no existe o está vacío, el pie no se agrega.
 *
 * El contenido se inserta tal cual (sin escapar), así que solo debe editarlo
 * un administrador con acceso a Parámetros del sistema.
 */
class EmailFooter
{
    /** Prefijo de los códigos de este grupo de parámetros. */
    public const PREFIX = 'PS-';

    /** Primer código cuando todavía no existe ningún parámetro PS. */
    public const FIRST_CODE = 'PS-00001';

    /** Descripción con la que se identifica el parámetro del footer. */
    public const DESCRIPTION = 'Footer de Aracode para las plantillas de correo (admite HTML)';

    /** Valor con el que nace el parámetro. */
    public const DEFAULT_VALUE = 'Desarrollado por Aracode Smart Solutions SAC | RUC 20611376031';

    /** Marca para no insertar el footer dos veces en el mismo HTML. */
    private const MARKER = 'data-aracode-footer';

    /**
     * Indica si el parámetro guarda código HTML que debe guardarse sin escapar.
     */
    public static function isRawCode(?string $code): bool
    {
        return $code !== null && str_starts_with(strtoupper(trim($code)), self::PREFIX);
    }

    /**
     * Contenido configurado del footer (texto o HTML), sin escapar.
     */
    public static function content(): string
    {
        try {
            if (! Schema::hasTable('parameters')) {
                return '';
            }

            $parametros = Parameter::query()
                ->where('parameter_code', 'like', self::PREFIX . '%')
                ->orderBy('id')
                ->get();

            if ($parametros->isEmpty()) {
                return '';
            }

            $parametro = $parametros->firstWhere('description', self::DESCRIPTION)
                ?? $parametros->first();

            return trim((string) ($parametro?->value_default ?? ''));
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Bloque HTML del footer listo para incrustar; vacío si no hay contenido.
     */
    public static function html(): string
    {
        $content = self::content();

        if ($content === '') {
            return '';
        }

        return '<div ' . self::MARKER . '="1" style="max-width:640px;margin:0 auto;padding:16px 20px 20px;'
            . 'text-align:center;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:#64748b;">'
            . $content
            . '</div>';
    }

    /**
     * Inserta el footer antes de </body> (o al final del HTML si no existe)
     * una sola vez. Si el footer está vacío, devuelve el HTML sin cambios.
     */
    public static function inject(string $html): string
    {
        if (trim($html) === '' || str_contains($html, self::MARKER)) {
            return $html;
        }

        $footer = self::html();

        if ($footer === '') {
            return $html;
        }

        $position = strripos($html, '</body>');

        if ($position === false) {
            return rtrim($html) . "\n" . $footer;
        }

        return substr($html, 0, $position) . $footer . "\n" . substr($html, $position);
    }
}
