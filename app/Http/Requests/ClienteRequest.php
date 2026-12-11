<?php

namespace App\Http\Requests;

use App\Models\Cliente;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $clienteParam = $this->route('cliente');
        $clienteId = $clienteParam instanceof Cliente ? $clienteParam->id : $clienteParam;

        return [
            'tipo_documento' => ['required', Rule::in(array_keys(Cliente::TIPOS_DOCUMENTO))],
            'numero_documento' => [
                'required',
                'string',
                'max:20',
                Rule::unique('clientes', 'numero_documento')->ignore($clienteId),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $tipo = $this->input('tipo_documento');
                    $numero = trim((string) $value);

                    if ($tipo === 'DNI' && ! preg_match('/^\d{8}$/', $numero)) {
                        $fail('El DNI debe tener exactamente 8 dígitos numéricos.');
                    }

                    if ($tipo === 'RUC' && ! preg_match('/^\d{11}$/', $numero)) {
                        $fail('El RUC debe tener exactamente 11 dígitos numéricos.');
                    }
                },
            ],
            'nombre' => ['required', 'string', 'max:200'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'departamento' => ['nullable', 'string', 'max:80', Rule::in(Cliente::DEPARTAMENTOS)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tipo_documento.required' => 'Selecciona el tipo de documento de identidad.',
            'tipo_documento.in' => 'El tipo de documento seleccionado no es válido.',
            'numero_documento.required' => 'Ingresa el número de documento.',
            'numero_documento.max' => 'El número de documento no debe superar los 20 caracteres.',
            'numero_documento.unique' => 'Ya existe un cliente registrado con ese número de documento.',
            'nombre.required' => 'Ingresa el nombre o razón social.',
            'nombre.max' => 'El nombre o razón social no debe superar los 200 caracteres.',
            'direccion.max' => 'La dirección no debe superar los 255 caracteres.',
            'telefono.max' => 'El teléfono no debe superar los 30 caracteres.',
            'departamento.in' => 'El departamento seleccionado no es válido.',
        ];
    }
}
