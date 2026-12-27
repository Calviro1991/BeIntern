<?php

namespace App\Http\Requests\Users;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignUserRolesRequest extends FormRequest
{
    /**
     * Determina se o utilizador está autorizado
     * a gerir os perfis da conta seleccionada.
     */
    public function authorize(): bool
    {
        $targetUser = $this->route('user');

        return $targetUser instanceof User
            && ($this->user()?->can(
                'assignRoles',
                $targetUser
            ) ?? false);
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {
        return [
            'roles' => [
                'required',
                'array',
                'list',
                'min:1',
            ],

            'roles.*' => [
                'bail',
                'required',
                'integer',
                'distinct',

                Rule::exists('roles', 'id')
                    ->where('guard_name', 'web')
                    ->where('name', '!=', Role::SUPER_ADMIN),
            ],
        ];
    }

    /**
     * Designação dos atributos.
     */
    public function attributes(): array
    {
        return [
            'roles' => 'perfis de acesso',
            'roles.*' => 'perfil de acesso',
        ];
    }

    /**
     * Mensagens personalizadas de validação.
     */
    public function messages(): array
    {
        return [
            'roles.required' =>
            'Seleccione pelo menos um perfil de acesso.',

            'roles.array' =>
            'Os perfis de acesso devem ser apresentados numa lista válida.',

            'roles.list' =>
            'A lista de perfis apresenta uma estrutura inválida.',

            'roles.min' =>
            'O utilizador deverá possuir pelo menos um perfil de acesso.',

            'roles.*.required' =>
            'O perfil de acesso é obrigatório.',

            'roles.*.integer' =>
            'O identificador do perfil de acesso é inválido.',

            'roles.*.distinct' =>
            'Não é permitido seleccionar o mesmo perfil mais de uma vez.',

            'roles.*.exists' =>
            'Um dos perfis seleccionados não existe ou não está disponível para atribuição.',
        ];
    }
}
