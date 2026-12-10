<?php

namespace App\Console\Commands;

use Illuminate\Queue\Console\WorkCommand;
use Illuminate\Queue\Events\WorkerStopping;

/**
 * Igual que `queue:work`, pero el aviso de parada dice SUCCESS (o ERROR) segun
 * el codigo de salida del worker.
 *
 * El mensaje original ("Worker STOPPED Maximum run time exceeded") es correcto
 * pero asusta en los logs de pm2: se muestra igual cuando el worker se recicla
 * por `--max-time` con exito. Aqui se agrega el resultado al lado:
 *
 *     2026-12-10 15:01:59 Worker STOPPED (SUCCESS) Maximum run time exceeded
 *
 * No se modifica nada de vendor: esta clase hereda de WorkCommand y solo
 * cambia la forma de imprimir la parada. Tiene la misma firma y las mismas
 * opciones, asi que los argumentos de ecosystem.config.cjs no cambian.
 */
class QueueWorkCommand extends WorkCommand
{
    /**
     * Descripcion que sale en `php artisan list` (la del comando original).
     *
     * @var string
     */
    protected $description = 'Start processing jobs on the queue as a daemon';

    /**
     * Escribe el motivo de la parada con el resultado del worker.
     *
     * @param  \Illuminate\Queue\Events\WorkerStopping  $event
     * @return void
     */
    protected function writeStopReason(WorkerStopping $event)
    {
        if ($this->output->isQuiet() || $this->output->isSilent() || is_null($event->reason)) {
            return;
        }

        // 0 = salida limpia (max-time, max-jobs, queue restart, SIGTERM).
        $ok = $event->status === 0;

        if ($this->outputUsingJson()) {
            $this->output->writeln(json_encode([
                'level' => $ok ? 'info' : 'warning',
                'connection' => $event->connectionName,
                'queue' => $event->queue,
                'status' => 'stopped',
                'result' => $ok ? 'SUCCESS' : 'ERROR',
                'reason' => $event->reason->value,
                'exit_code' => $event->status,
                'jobs_processed' => $event->jobsProcessed,
                'memory' => is_null($event->memoryUsage) ? null : round($event->memoryUsage, 1),
                'timestamp' => $this->now()->format('Y-m-d\TH:i:s.uP'),
            ]));

            return;
        }

        $this->output->writeln(sprintf(
            '  <fg=gray>%s</> Worker <fg=%s;options=bold>STOPPED (%s)</> <fg=gray>%s</>',
            $this->now()->format('Y-m-d H:i:s'),
            $ok ? 'green' : 'red',
            $ok ? 'SUCCESS' : 'ERROR',
            $event->reason->description(),
        ));
    }
}
