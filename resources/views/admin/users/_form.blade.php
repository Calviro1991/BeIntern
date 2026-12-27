@php
    $isEdit = isset($user) && $user->exists;

    $personalFields = [
        ['name', 'Nome completo', 'text', 'bi-person', 'Introduza o nome completo', 255, true, 'name'],
        ['email', 'E-mail', 'email', 'bi-envelope', 'nome@fas.co.ao', 255, true, 'email'],
        ['phone', 'Telefone', 'tel', 'bi-telephone', '+244 9XX XXX XXX', 30, false, 'tel'],
    ];
@endphp

<div class="beintern-user-form">

    <div class="row g-4">

        {{-- COLUNA PRINCIPAL --}}

        <div class="col-12 col-xl-7">

            {{-- Informações pessoais --}}

            <section class="uf-card mb-4">

                <div class="uf-header">

                    <div class="uf-icon">
                        <i class="bi bi-person"></i>
                    </div>

                    <div>
                        <h2>Informações pessoais</h2>
                        <p>Dados de identificação e contacto.</p>
                    </div>

                </div>

                <div class="uf-body">

                    @foreach ($personalFields as [$field, $label, $type, $icon, $placeholder, $max, $required, $autocomplete])

                        <div class="{{ !$loop->last ? 'mb-4' : '' }}">

                            <label for="{{ $field }}" class="form-label">

                                {{ $label }}

                                @if ($required)
                                    <span class="text-danger">*</span>
                                @endif

                            </label>

                            <div class="input-group has-validation">

                                <span class="input-group-text">
                                    <i class="bi {{ $icon }}"></i>
                                </span>

                                <input
                                    type="{{ $type }}"
                                    id="{{ $field }}"
                                    name="{{ $field }}"
                                    value="{{ old($field, $user?->{$field} ?? '') }}"
                                    placeholder="{{ $placeholder }}"
                                    maxlength="{{ $max }}"
                                    autocomplete="{{ $autocomplete }}"
                                    class="form-control @error($field) is-invalid @enderror"
                                    @required($required)>

                                @error($field)
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    @endforeach

                </div>

            </section>

            {{-- Informações profissionais --}}

            <section class="uf-card">

                <div class="uf-header">

                    <div class="uf-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>

                    <div>
                        <h2>Informações profissionais</h2>
                        <p>Enquadramento institucional.</p>
                    </div>

                </div>

                <div class="uf-body">

                    <div class="mb-4">

                        <label for="employee_number" class="form-label">
                            N.º de funcionário
                        </label>

                        <div class="input-group has-validation">

                            <span class="input-group-text">
                                <i class="bi bi-person-vcard"></i>
                            </span>

                            <input
                                type="text"
                                id="employee_number"
                                name="employee_number"
                                value="{{ old('employee_number', $user->employee_number ?? '') }}"
                                class="form-control @error('employee_number') is-invalid @enderror"
                                placeholder="Introduza o número de funcionário"
                                maxlength="50">

                            @error('employee_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    <div class="mb-4">

                        <label for="department_id" class="form-label">
                            Departamento
                        </label>

                        <div class="input-group has-validation">

                            <span class="input-group-text">
                                <i class="bi bi-building"></i>
                            </span>

                            <select
                                id="department_id"
                                name="department_id"
                                class="form-select @error('department_id') is-invalid @enderror">

                                <option value="">
                                    Seleccione o departamento
                                </option>

                                @foreach ($departments as $department)

                                    <option
                                        value="{{ $department->id }}"
                                        @selected(
                                            (string) old('department_id', $user->department_id ?? '')
                                            === (string) $department->id
                                        )>

                                        {{ $department->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('department_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                    <div>

                        <label for="job_title" class="form-label">
                            Cargo ou função
                        </label>

                        <div class="input-group has-validation">

                            <span class="input-group-text">
                                <i class="bi bi-briefcase"></i>
                            </span>

                            <input
                                type="text"
                                id="job_title"
                                name="job_title"
                                value="{{ old('job_title', $user->job_title ?? '') }}"
                                class="form-control @error('job_title') is-invalid @enderror"
                                placeholder="Introduza o cargo ou função"
                                maxlength="150">

                            @error('job_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                </div>

            </section>

        </div>

        {{-- COLUNA COMPLEMENTAR --}}

        <div class="col-12 col-xl-5">

            {{-- Fotografia de perfil --}}

            <section class="uf-card mb-4">

                <div class="uf-header">

                    <div class="uf-icon">
                        <i class="bi bi-camera"></i>
                    </div>

                    <div>
                        <h2>Fotografia de perfil</h2>
                    </div>

                </div>

                <div class="uf-body text-center">

                    <div class="uf-photo">

                        <img
                            data-uf-photo-preview
                            alt="Pré-visualização da fotografia"
                            @if ($isEdit && $user->avatar)
                                src="{{ Storage::disk('public')->url($user->avatar) }}"
                            @else
                                hidden
                            @endif>

                        <i class="bi bi-person"
                           data-uf-photo-placeholder
                           @if ($isEdit && $user->avatar) hidden @endif>
                        </i>

                    </div>

                    <label for="avatar" class="form-label">
                        Carregar fotografia
                    </label>

                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        accept="image/jpeg,image/png,image/webp"
                        class="form-control @error('avatar') is-invalid @enderror"
                        aria-describedby="avatar-help">

                    <div id="avatar-help" class="form-text mt-2">
                        JPG, JPEG, PNG ou WebP. Máximo de 2 MB.
                    </div>

                    @error('avatar')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                </div>

            </section>

            {{-- Segurança e acesso --}}

            <section class="uf-card mb-4">

                <div class="uf-header">

                    <div class="uf-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <div>
                        <h2>Segurança e acesso</h2>
                        <p>Definição das credenciais.</p>
                    </div>

                </div>

                <div class="uf-body">

                    @if ($isEdit)

                        <div class="uf-help mb-3">

                            <i class="bi bi-info-circle"></i>

                            Deixe os campos de senha vazios para manter
                            a senha actual.

                        </div>

                    @endif

                    @foreach ([
                        'password' => $isEdit ? 'Nova senha' : 'Senha',
                        'password_confirmation' => 'Confirmar senha'
                    ] as $field => $label)

                        <div class="mb-3">

                            <label for="{{ $field }}" class="form-label">

                                {{ $label }}

                                @unless ($isEdit)
                                    <span class="text-danger">*</span>
                                @endunless

                            </label>

                            <div class="input-group has-validation">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    id="{{ $field }}"
                                    name="{{ $field }}"
                                    class="form-control @error($field) is-invalid @enderror"
                                    placeholder="{{ $field === 'password' ? 'Introduza a senha' : 'Confirme a senha' }}"
                                    autocomplete="new-password"
                                    minlength="12"
                                    maxlength="72"
                                    aria-describedby="password-help"
                                    @required(!$isEdit)>

                                <button
                                    type="button"
                                    class="btn uf-password-toggle"
                                    data-password-toggle
                                    aria-controls="{{ $field }}"
                                    aria-label="Mostrar {{ mb_strtolower($label) }}">

                                    <i class="bi bi-eye" aria-hidden="true"></i>

                                </button>

                                @error($field)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    @endforeach

                    <div class="uf-password-rules" id="password-help">

                        <strong>
                            <i class="bi bi-shield-check me-1"></i>
                            Requisitos da senha
                        </strong>

                        <ul>
                            <li>Mínimo de 12 caracteres</li>
                            <li>Letras maiúsculas e minúsculas</li>
                            <li>Números e símbolos</li>
                        </ul>

                    </div>

                </div>

            </section>

            {{-- Estado administrativo --}}

            <section class="uf-card">

                <div class="uf-header">

                    <div class="uf-icon">
                        <i class="bi bi-person-check"></i>
                    </div>

                    <div>
                        <h2>Estado da conta</h2>
                    </div>

                </div>

                <div class="uf-body">

                    @unless ($isEdit)

                        <fieldset>

                            <legend class="form-label fs-6">

                                Estado inicial da conta
                                <span class="text-danger">*</span>

                            </legend>

                            <label class="uf-status-option uf-status-active mb-2">

                                <input
                                    type="radio"
                                    name="is_active"
                                    value="1"
                                    @checked((string) old('is_active', '1') === '1')
                                    required>

                                <i class="bi bi-person-check"></i>

                                <span>
                                    <strong>Activo</strong>
                                    <small>Permitir acesso ao sistema.</small>
                                </span>

                            </label>

                            <label class="uf-status-option uf-status-inactive">

                                <input
                                    type="radio"
                                    name="is_active"
                                    value="0"
                                    @checked((string) old('is_active', '1') === '0')
                                    required>

                                <i class="bi bi-person-lock"></i>

                                <span>
                                    <strong>Inactivo</strong>
                                    <small>Manter o acesso bloqueado.</small>
                                </span>

                            </label>

                            @error('is_active')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                        </fieldset>

                    @else

                        <span class="badge {{ $user->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">

                            <i class="bi {{ $user->is_active ? 'bi-check-circle' : 'bi-x-circle' }} me-1"></i>

                            {{ $user->is_active ? 'Conta activa' : 'Conta inactiva' }}

                        </span>

                        <p class="form-text mt-3 mb-0">
                            O estado da conta é alterado através das acções
                            de activação e desactivação.
                        </p>

                    @endunless

                </div>

            </section>

        </div>

    </div>

    {{-- Barra de acções --}}

    <div class="uf-actions mt-4">

        <small class="text-body-secondary">
            <span class="text-danger">*</span>
            Campos de preenchimento obrigatório.
        </small>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('users.index') }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-x-lg me-1"></i>
                Cancelar

            </a>

            <button type="submit" class="btn beintern-btn-primary">

                <i class="bi {{ $isEdit ? 'bi-check-lg' : 'bi-person-plus' }} me-2"></i>

                {{ $isEdit ? 'Guardar alterações' : 'Registar utilizador' }}

            </button>

        </div>

    </div>

</div>
