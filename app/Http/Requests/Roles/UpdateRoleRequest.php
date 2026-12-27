<?php

namespace App\Http\Requests\Roles;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends FormRequest
{
    /**
     * Determina se o utilizador está autorizado
     * a actualizar o perfil de acesso.
     */
    public function authorize(): bool
    {
        $role = $this->route('role');
        $user = $this->user();

        return $role instanceof Role
            && $user !== null
            && $user->can('update', $role)
            && $user->can('assignPermissions', $role);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name'))
                ? strtolower(trim($this->input('name')))
                : $this->input('name'),

            'display_name' => is_string($this->input('display_name'))
                ? trim($this->input('display_name'))
                : $this->input('display_name'),

            'description' => is_string($this->input('description'))
                ? trim($this->input('description'))
                : $this->input('description'),
        ]);

        /*
    |--------------------------------------------------------------------------
    | Normalização das permissões
    |--------------------------------------------------------------------------
    |
    | Quando o formulário de permissões é submetido sem nenhuma
    | caixa seleccionada, o navegador não envia permissions[].
    |
    | O campo permissions_submitted permite identificar essa
    | situação e disponibilizar um array vazio ao Controller.
    |
    */

        if (
            $this->boolean('permissions_submitted')
            && $this->missing('permissions')
        ) {
            $this->merge([
                'permissions' => [],
            ]);
        }
    }

    /**
     * Define as regras de validação.
     */
    public function rules(): array
    {
        $role = $this->route('role');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',

                Rule::notIn(array_merge(
                    array_keys(config('beintern_access.roles', [])),
                    config('beintern_access.pending_roles', [])
                )),

                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role),
            ],

            'display_name' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'permissions' => [
                'nullable',
                'array',
                'list',
            ],

            'permissions.*' => [
                'required',
                'integer',
                'distinct',

                Rule::exists('permissions', 'id')
                    ->where('guard_name', 'web'),
            ],
        ];
    }

    /**
     * Define os nomes dos campos apresentados
     * nas mensagens de validação.
     */
    public function attributes(): array
    {
        return [
            'name' => 'identificador do perfil',
            'display_name' => 'nome do perfil',
            'description' => 'descrição',
            'permissions' => 'permissões',
            'permissions.*' => 'permissão',
        ];
    }

    /**
     * Define as mensagens personalizadas de validação.
     */
    public function messages(): array
    {
        return [
            'name.required' =>
            'O identificador do perfil é obrigatório.',

            'name.string' =>
            'O identificador do perfil deve ser um texto.',

            'name.max' =>
            'O identificador não pode exceder 100 caracteres.',

            'name.regex' =>
            'O identificador deve conter apenas letras minúsculas, números e hífenes entre palavras.',

            'name.not_in' =>
            'Este identificador está reservado aos perfis fundamentais do sistema.',

            'name.unique' =>
            'Já existe outro perfil com este identificador.',

            'display_name.required' =>
            'O nome do perfil é obrigatório.',

            'display_name.string' =>
            'O nome do perfil deve ser um texto.',

            'display_name.max' =>
            'O nome do perfil não pode exceder 150 caracteres.',

            'description.string' =>
            'A descrição deve ser um texto.',

            'description.max' =>
            'A descrição não pode exceder 2000 caracteres.',

            'permissions.array' =>
            'As permissões devem ser apresentadas numa lista.',

            'permissions.list' =>
            'A lista de permissões possui um formato inválido.',

            'permissions.*.required' =>
            'A permissão seleccionada é obrigatória.',

            'permissions.*.integer' =>
            'O identificador da permissão é inválido.',

            'permissions.*.distinct' =>
            'Não é permitido seleccionar permissões duplicadas.',

            'permissions.*.exists' =>
            'Uma das permissões seleccionadas não existe ou não está disponível.',
        ];
    }
}
