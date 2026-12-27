<?php

namespace App\Http\Requests\Users;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determina se o utilizador pode executar esta operação,
     * de acordo com a UserPolicy.
     */
    public function authorize(): bool
    {
        $user = $this->route('user');

        return $user instanceof User
            && ($this->user()?->can('update', $user) ?? false);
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
     * Regras de validação para a actualização de utilizadores.
     */
    public function rules(): array
    {
        /** @var User $user */
        $user = $this->route('user');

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
                Rule::unique('users', 'email')
                    ->ignore($user),
            ],

            'employee_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'employee_number')
                    ->ignore($user),
            ],

            /*
            |--------------------------------------------------------------------------
            | Validação do departamento
            |--------------------------------------------------------------------------
            |
            | Permite seleccionar departamentos activos.
            | Permite manter um departamento inactivo já associado.
            | Impede novas associações a departamentos inactivos.
            | Exclui departamentos logicamente eliminados.
            |
            */

            'department_id' => [
                'nullable',
                'integer',

                Rule::exists('departments', 'id')
                    ->whereNull('deleted_at')
                    ->where(function ($query) use ($user) {

                        $query->where(function ($query) use ($user) {

                            $query->where('is_active', true);

                            if ($user->department_id !== null) {
                                $query->orWhere(
                                    'id',
                                    $user->department_id
                                );
                            }
                        });
                    }),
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
                'nullable',
                'string',
                'max:72',
                Password::min(12)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
                'confirmed',
            ],

            /*
            |--------------------------------------------------------------------------
            | Protecção do estado da conta
            |--------------------------------------------------------------------------
            |
            | A activação e desactivação devem ocorrer exclusivamente
            | através das operações específicas do UserController.
            |
            */

            'is_active' => [
                'prohibited',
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
            'O endereço de e-mail indicado já se encontra registado por outro utilizador.',

            'employee_number.unique' =>
            'O número de funcionário indicado já se encontra registado por outro utilizador.',

            'department_id.exists' =>
            'O departamento seleccionado não existe, foi eliminado ou não está disponível para associação.',

            'password.confirmed' =>
            'A confirmação da senha não corresponde à senha introduzida.',

            'avatar.image' =>
            'A fotografia de perfil deve ser uma imagem válida.',

            'avatar.max' =>
            'A fotografia de perfil não deve exceder 2 MB.',

            'is_active.prohibited' =>
            'O estado da conta deve ser alterado através das operações de activação ou desactivação.',
        ];
    }
}
