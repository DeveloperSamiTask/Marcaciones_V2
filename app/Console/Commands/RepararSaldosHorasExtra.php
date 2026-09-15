<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RepararSaldosHorasExtra extends Command
{
    protected $signature = 'he:reparar-saldos
                            {--empleado= : Limita la revisión a un empleado}
                            {--apply : Aplica los saldos; sin esta opción solo simula}';

    protected $description = 'Detecta y repara saldos de HE borrados usando el último saldo restante del historial';

    public function handle(): int
    {
        $ultimoMovimiento = DB::table('reporte_he_consumidas')
            ->selectRaw('empleado_id, fecha_he, MAX(id) as ultimo_id')
            ->groupBy('empleado_id', 'fecha_he');

        $query = DB::table('horarios as h')
            ->joinSub($ultimoMovimiento, 'ultimo', function ($join) {
                $join->on('ultimo.empleado_id', '=', 'h.empleado_id')
                    ->on('ultimo.fecha_he', '=', 'h.fecha');
            })
            ->join('reporte_he_consumidas as r', 'r.id', '=', 'ultimo.ultimo_id')
            ->join('empleados as e', 'e.id', '=', 'h.empleado_id')
            ->whereRaw('TIME_TO_SEC(r.extra_restante) > 0')
            ->where(function ($query) {
                $query->whereNull('h.extra')
                    ->orWhereRaw('TIME_TO_SEC(h.extra) = 0');
            })
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('marcacions as m')
                    ->whereColumn('m.empleado_id', 'h.empleado_id')
                    ->whereColumn('m.fecha', 'h.fecha')
                    ->where('m.estado_horas_extra', 1);
            })
            ->when($this->option('empleado'), function ($query, $empleadoId) {
                $query->where('h.empleado_id', $empleadoId);
            })
            ->orderBy('e.apellidos')
            ->orderBy('h.fecha')
            ->select([
                'h.id as horario_id',
                'h.empleado_id',
                'e.apellidos',
                'e.nombres',
                'h.fecha',
                'h.extra as saldo_actual',
                'r.extra_restante as saldo_historial',
                'r.extra_consumido as ultimo_consumo',
                'r.id as movimiento_id',
            ]);

        $afectados = $query->get();

        if ($afectados->isEmpty()) {
            $this->info('No se encontraron saldos aprobados pendientes de reparación.');

            return self::SUCCESS;
        }

        $this->table(
            ['Horario', 'Empleado', 'Nombre', 'Fecha HE', 'Actual', 'A restaurar', 'Último consumo', 'Movimiento'],
            $afectados->map(fn ($fila) => [
                $fila->horario_id,
                $fila->empleado_id,
                trim($fila->apellidos.' '.$fila->nombres),
                $fila->fecha,
                $fila->saldo_actual ?? 'NULL',
                $fila->saldo_historial,
                $fila->ultimo_consumo,
                $fila->movimiento_id,
            ])->all()
        );

        if (! $this->option('apply')) {
            $this->warn("Simulación: {$afectados->count()} saldo(s) detectado(s). No se modificó la base de datos.");

            return self::SUCCESS;
        }

        DB::transaction(function () use ($afectados) {
            foreach ($afectados as $fila) {
                DB::table('horarios')
                    ->where('id', $fila->horario_id)
                    ->where(function ($query) {
                        $query->whereNull('extra')
                            ->orWhereRaw('TIME_TO_SEC(extra) = 0');
                    })
                    ->update([
                        'extra' => $fila->saldo_historial,
                        'calculo_manual' => 1,
                        'updated_at' => now(),
                    ]);
            }
        });

        $this->info("Reparación aplicada a {$afectados->count()} saldo(s).");

        return self::SUCCESS;
    }
}
