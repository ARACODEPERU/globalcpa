<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Agrega a la integración MercadoPago de IntegrationHub los campos de
 * credenciales que se administran desde Tesorería → Configuración.
 *
 * Los valores se crean vacíos: mientras estén vacíos se usa el .env como
 * respaldo (MERCADOPAGO_KEY, MERCADOPAGO_TOKEN, etc.). Es idempotente.
 */
return new class extends Migration
{
    /**
     * Campos nuevos: nombre, tipo y orden.
     *
     * @var array<string, array{type: string, order: int}>
     */
    private array $fields = [
        'public_key' => ['type' => 'text', 'order' => 1],
        'access_token' => ['type' => 'password', 'order' => 2],
        'test_public_key' => ['type' => 'text', 'order' => 4],
        'test_access_token' => ['type' => 'password', 'order' => 5],
    ];

    public function up(): void
    {
        if (! Schema::hasTable('integrations') || ! Schema::hasTable('integration_auth')) {
            return;
        }

        $integrationId = DB::table('integrations')
            ->whereRaw('LOWER(name) = ?', ['mercadopago'])
            ->value('id');

        if (! $integrationId) {
            $integrationId = DB::table('integrations')->insertGetId([
                'name' => 'MercadoPago',
                'url_base' => 'https://api.mercadopago.com',
                'description' => 'Credenciales de la cuenta de MercadoPago usadas por cobros online y suscripciones.',
                'execution_type' => 'manual',
                'is_active' => 1,
                'config' => json_encode(['timeout' => 30]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($this->fields as $field => $config) {
            $exists = DB::table('integration_auth')
                ->where('integration_id', $integrationId)
                ->whereRaw('LOWER(field_name) = ?', [$field])
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('integration_auth')->insert([
                'integration_id' => $integrationId,
                'field_name' => $field,
                'field_value' => null,
                'field_type' => $config['type'],
                'auth_location' => 'header',
                'is_enabled' => 1,
                'sort_order' => $config['order'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('integrations') || ! Schema::hasTable('integration_auth')) {
            return;
        }

        $integrationId = DB::table('integrations')
            ->whereRaw('LOWER(name) = ?', ['mercadopago'])
            ->value('id');

        if (! $integrationId) {
            return;
        }

        DB::table('integration_auth')
            ->where('integration_id', $integrationId)
            ->whereIn('field_name', array_keys($this->fields))
            ->delete();
    }
};
