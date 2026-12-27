<?php

namespace App\Http\Requests\Users;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    /**
     * Determina se o utilizador pode registar novas contas,
     * de acordo com a UserPolicy.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', User::class) ?? false;
    }

    /**
     * Normaliza os dados antes da validação.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->email)) {
            $this->merge([
                'email' => strtolower(trim($this->email)),
            ]);
        }

        if (is_string($this->name)) {
            $this->merge([
                'name' => trim($this->name),
            ]);
        }
    }

    /**
     * Regras de validação para o registo de utilizadores.
     */
    public function rules(): array
    {
        return [

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'employee_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'employee_number'),
            ],

            /*
            |--------------------------------------------------------------------------
            | Associação ao departamento
            |--------------------------------------------------------------------------
            |
            | A associação é opcional.
            | Apenas departamentos activos e não eliminados
            | podem receber novos utilizadores.
            |
            */

            'department_id' => [
                'nullable',
                'integer',
                Rule::exists('departments', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'job_title' => [
                'nullable',
                'string',
                'max:150',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'password' => [
                'required',
                'string',
                'max:72',
                Password::min(12)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
                'confirmed',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Designação dos atributos em português de Angola.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome completo',
            'email' => 'endereço de e-mail',
            'employee_number' => 'número de funcionário',
            'department_id' => 'departamento',
            'phone' => 'telefone',
            'job_title' => 'cargo ou função',
            'avatar' => 'fotografia de perfil',
            'password' => 'senha',
            'password_confirmation' => 'confirmação da senha',
            'is_active' => 'estado da conta',
        ];
    }

    /**
     * Mensagens específicas de validação.
     */
    public function messages(): array
    {
        return [

            'email.unique' =>
            'O endereço de e-mail indicado já se encontra registado.',

            'employee_number.unique' =>
            'O número de funcionário indicado já se encontra registado.',

            'department_id.exists' =>
            'O departamento seleccionado não existe, foi eliminado ou encontra-se inactivo.',

            'password.confirmed' =>
            'A confirmação da senha não corresponde à senha introduzida.',

            'avatar.image' =>
            'A fotografia de perfil deve ser uma imagem válida.',

            'avatar.max' =>
            'A fotografia de perfil não deve exceder 2 MB.',
        ];
    }
}
