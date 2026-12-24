<?php

namespace App\Http\Requests\User;

use App\Models\Empleado;
use Illuminate\Validation\Validator;

trait ValidatesSupervisorAssignments
{
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty() || (int) $this->input('rol_id') !== 5) {
                return;
            }

            $empresas = array_map('intval', $this->input('empresas_asignadas') ?? []);
            $asignaciones = $this->input('empleados_a_cargo') ?? [];
            $empleados = Empleado::whereIn('id', array_column($asignaciones, 'empleado_id'))
                ->pluck('empresa_id', 'id');

            foreach ($asignaciones as $index => $asignacion) {
                $empresaId = (int) $asignacion['empresa_id'];
                if (! in_array($empresaId, $empresas, true)
                    || (int) $empleados->get($asignacion['empleado_id']) !== $empresaId) {
                    $validator->errors()->add("empleados_a_cargo.$index", 'El empleado debe pertenecer a una empresa asignada.');
                }
            }
        });
    }
}
