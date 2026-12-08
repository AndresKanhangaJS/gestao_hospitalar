<?php

namespace App\Http\Requests\Faturacao;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clienteId = $this->route('cliente')->id ?? decodificar($this->route('cliente'));

        return [
            'tipo_cliente'      => 'required|string|in:paciente,externo',
            'paciente_id'       => 'nullable|exists:pacientes,id',
            'nome'              => 'required_if:tipo_cliente,externo|string|max:255',
            'tipo_documento'    => 'nullable|string|max:50',
            'numero_documento'  => "nullable|string|max:30|unique:faturacao_clientes,numero_documento,{$clienteId}",
            'telefone'          => 'nullable|string|max:20',
            'email'             => 'nullable|email|max:255',
            'morada'            => 'nullable|string|max:1000',
            'seguradora_id'     => 'nullable|exists:seguradoras,id',
            'status'            => 'nullable|string|in:activo,inactivo',
        ];
    }

    public function messages(): array
    {
        return [
            'tipo_cliente.required' => 'Tipo de cliente obrigatório.',
        ];
    }
}
