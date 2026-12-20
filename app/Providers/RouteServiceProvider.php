<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';
    public const CARRITO = '/carrito';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Servidor MCP del Académico: un agente encadena muchas llamadas al
        // armar un curso, así que el tope por minuto es holgado y el de la
        // hora frena a un cliente mal configurado que reintenta en bucle. Cada
        // límite lleva su sufijo en la clave para no compartir contador.
        RateLimiter::for('mcp', function (Request $request) {
            $llave = $request->user()?->id ?: $request->ip();

            return [
                Limit::perMinute(60)->by($llave . ':minuto'),
                Limit::perHour(600)->by($llave . ':hora'),
            ];
        });
    }
}
