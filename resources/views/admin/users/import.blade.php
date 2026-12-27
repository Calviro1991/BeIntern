@extends('layouts.admin')

@section('title', 'Importar colaboradores')

@section('page-section', 'Gestão / Utilizadores')

@section('page-title', 'Importar colaboradores')

@section('page-icon', 'bi bi-file-earmark-spreadsheet')

@section('page-description', 'Importação de colaboradores através de ficheiros Excel.')

@section('page-actions')
    <a href="{{ route('users.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-2"></i>
        Voltar aos utilizadores
    </a>
@endsection

@section('admin-content')

    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">

            <div class="card beintern-card">

                <div class="card-header beintern-card-header">
                    <h2 class="beintern-card-title">
                        <i class="bi bi-file-earmark-excel me-2"></i>
                        Carregar ficheiro Excel
                    </h2>

                    <p class="beintern-card-description">
                        Seleccione um ficheiro Excel contendo os
                        colaboradores que pretende importar.
                    </p>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success" role="status">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('users.import.preview') }}" enctype="multipart/form-data">

                        @csrf

                        <div class="mb-4">
                            <label for="file" class="form-label">
                                Ficheiro Excel
                            </label>

                            <input type="file" name="file" id="file"
                                class="form-control @error('file') is-invalid @enderror" accept=".xlsx" required>

                            <div class="form-text">
                                Formato permitido: XLSX.
                                Tamanho máximo: 5 MB.
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <div class="fw-semibold mb-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Estrutura obrigatória do Excel
                            </div>

                            O ficheiro deve conter as colunas:
                            <strong>NOME</strong>,
                            <strong>FUNÇÃO</strong> e
                            <strong>EMAIL INSTITUCIONAL</strong>.
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn beintern-btn-primary">
                                <i class="bi bi-eye me-2"></i>
                                Pré-visualizar
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>



    {{-- ==========================================
     PRÉ-VISUALIZAÇÃO DA IMPORTAÇÃO
========================================== --}}

    @if (isset($preview))

        <div class="row mt-4">
            <div class="col-12">

                <div class="card beintern-card">

                    <div class="card-header beintern-card-header">
                        <h2 class="beintern-card-title">
                            <i class="bi bi-table me-2"></i>
                            Pré-visualização dos colaboradores
                        </h2>

                        <p class="beintern-card-description">
                            Confira os dados antes de confirmar
                            a importação.
                        </p>
                    </div>

                    <div class="card-body">

                        <div class="row g-3 mb-4">

                            <div class="col-12 col-md-4">
                                <div class="card border">
                                    <div class="card-body">
                                        <div class="text-body-secondary small">
                                            Total no Excel
                                        </div>
                                        <div class="fs-3 fw-bold">
                                            {{ $preview['total'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="card border">
                                    <div class="card-body">
                                        <div class="text-body-secondary small">
                                            Novos colaboradores
                                        </div>
                                        <div class="fs-3 fw-bold text-success">
                                            {{ $preview['new'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="card border">
                                    <div class="card-body">
                                        <div class="text-body-secondary small">
                                            Já existentes
                                        </div>
                                        <div class="fs-3 fw-bold text-warning">
                                            {{ $preview['existing'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="table-responsive">
                            <table class="table beintern-table align-middle">

                                <thead>
                                    <tr>
                                        <th>Linha</th>
                                        <th>Nome</th>
                                        <th>E-mail institucional</th>
                                        <th>Função</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($preview['records'] as $record)
                                        <tr>
                                            <td>
                                                {{ $record['line'] }}
                                            </td>

                                            <td>
                                                {{ $record['name'] }}
                                            </td>

                                            <td>
                                                {{ $record['email'] }}
                                            </td>

                                            <td>
                                                {{ $record['job_title'] ?? '—' }}
                                            </td>

                                            <td>
                                                @if ($record['status'] === 'new')
                                                    <span class="badge bg-success-subtle text-success">
                                                        Novo
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning">
                                                        Já existente
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                        <div class="alert alert-info mt-3">
                            <i class="bi bi-shield-check me-2"></i>
                            A pré-visualização não altera os
                            utilizadores existentes nem cria
                            novas contas.
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn beintern-btn-primary" disabled
                                title="A confirmação será activada após a integração da auditoria">

                                <i class="bi bi-check-circle me-2"></i>
                                Confirmar importação

                            </button>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    @endif



@endsection
