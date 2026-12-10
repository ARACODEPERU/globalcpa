<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Parameter;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Support\ServiceProvider;
use App\Rules\SizeExistence;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // El comando queue:work propio necesita el mismo worker y cache que el
        // de Laravel, que se arman con los alias 'queue.worker' y
        // 'cache.store'. Sin este binding el contenedor intenta construir
        // Worker por su cuenta y falla (pide un callable $isDownForMaintenance).
        $this->app->singleton(\App\Console\Commands\QueueWorkCommand::class, function ($app) {
            return new \App\Console\Commands\QueueWorkCommand($app['queue.worker'], $app['cache.store']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // El sitio puede servirse en un host distinto al APP_URL (por ejemplo
        // globalcpa.test mientras APP_URL es localhost). Sin esto, route() y
        // Ziggy generan enlaces absolutos al host equivocado y la navegacion
        // del sidebar termina en un 404.
        if (!app()->runningInConsole() && request()->getHost()) {
            URL::forceRootUrl(request()->root());
        }

        // Un aviso de deprecacion impreso por PHP se cuela en el cuerpo de las
        // respuestas JSON (Inertia, axios) y las rompe. Los errores reales se
        // siguen mostrando.
        if (!app()->runningInConsole()) {
            error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        }

        Validator::extend('size_existence', function ($attribute, $value, $parameters, $validator) {
            $rule = new SizeExistence($parameters);

            return $rule->passes($attribute, $value);
        });

        Inertia::share('company', function () {
            return Company::first();
        });

        Inertia::share([
            'MERCADOPAGO_KEY' => config('services.mercadopago.key'),
            'MERCADOPAGO_MAX_INSTALLMENTS' => config('services.mercadopago.max_installments'),
        ]);

        // SQLite no conoce las collations de MySQL. Las pruebas corren sobre
        // sqlite :memory: y algunas migraciones declaran collation explicita,
        // asi que se registran en el PDO para que el esquema pueda crearse.
        Event::listen(ConnectionEstablished::class, function (ConnectionEstablished $event) {
            if ($event->connection->getDriverName() !== 'sqlite') {
                return;
            }

            $pdo = $event->connection->getPdo();

            if (!$pdo instanceof \PDO) {
                return;
            }

            foreach ([
                'utf8mb4_unicode_ci',
                'utf8mb4_general_ci',
                'utf8mb4_spanish_ci',
                'utf8mb4_spanish2_ci',
                'utf8mb4_0900_ai_ci',
                'utf8mb4_bin',
            ] as $collation) {
                $pdo->sqliteCreateCollation($collation, fn ($a, $b) => strcmp($a, $b));
            }
        });
    }
}
