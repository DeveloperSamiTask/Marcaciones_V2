<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    use ValidatesSupervisorAssignments;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'email' => ['required', 'email:rfc,dns'],
            'password' => 'nullable|string', // Requerido, mínimo 8 caracteres, debe coincidir con "password_confirmation"
            'rol_id' => 'required|exists:roles,id',
            'empleado_id' => 'required|exists:empleados,id',
            'empresas_asignadas' => 'nullable|array',
            'empresas_asignadas.*' => 'exists:empresas,id',
            'empleados_a_cargo' => 'nullable|array',
            'empleados_a_cargo.*.empleado_id' => 'required|integer|distinct|exists:empleados,id',
            'empleados_a_cargo.*.empresa_id' => 'required|integer|exists:empresas,id',
        ];
    }
}
