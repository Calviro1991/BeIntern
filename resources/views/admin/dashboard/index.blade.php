@extends('layouts.admin')

@section('title', 'Dashboard Executivo')

@section('page-section', 'Dashboard Executivo / Dashboard')

@section('page-icon', 'bi-speedometer2')

@section('page-title', 'Dashboard Executivo')

@section('page-description',
    'Monitorização e acompanhamento dos estágios comunitários.')

@section('admin-content')

    <div class="beintern-dashboard">

        {{-- Apresentação executiva --}}

        <div class="beintern-card mb-4">

            <div class="card-body p-4">

                <div class="d-flex flex-column flex-lg-row
                            justify-content-between
                            align-items-lg-center gap-3">

                    <div>

                        <h4 class="fw-bold mb-2">
                            Bem-vindo, {{ auth()->user()->name }}
                        </h4>

                        <p class="text-muted mb-0">
                            Acompanhe os indicadores e as actividades
                            do Programa de Estágios Comunitários.
                        </p>

                    </div>

                    <span class="text-muted small">

                        <i class="bi bi-calendar3 me-1"></i>

                        {{ now('Africa/Luanda')->format('d/m/Y') }}

                    </span>

                </div>

            </div>

        </div>

        {{-- Indicadores principais --}}

        @php

            $cards = [
                ['Instituições', 'bi-building', 'primary'],
                ['Vagas de estágio', 'bi-briefcase', 'info'],
                ['Candidaturas', 'bi-file-earmark-person', 'warning'],
                ['Estagiários', 'bi-people', 'success'],
            ];

        @endphp

        <div class="row g-3 mb-4">

            @foreach ($cards as [$title, $icon, $color])

                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="beintern-card h-100">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between
                                        align-items-start mb-3">

                                <span class="text-muted fw-medium">
                                    {{ $title }}
                                </span>

                                <div class="rounded-3 bg-{{ $color }}
                                            bg-opacity-10 text-{{ $color }}
                                            px-3 py-2">

                                    <i class="bi {{ $icon }} fs-5"></i>

                                </div>

                            </div>

                            <div class="display-6 fw-bold mb-1">
                                —
                            </div>

                            <div class="small text-muted">
                                Dados ainda indisponíveis
                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- Indicadores analíticos --}}

        <div class="row g-3 mb-4">

            <div class="col-12 col-xl-8">

                <div class="beintern-card h-100">

                    <div class="beintern-card-header">

                        <h5 class="beintern-card-title">

                            <i class="bi bi-graph-up-arrow me-2"></i>

                            Evolução das candidaturas

                        </h5>

                    </div>

                    <div class="card-body text-center text-muted py-5">

                        <i class="bi bi-bar-chart fs-1 d-block mb-3"></i>

                        Indicadores disponíveis após a implementação
                        do módulo de candidaturas.

                    </div>

                </div>

            </div>

            <div class="col-12 col-xl-4">

                <div class="beintern-card h-100">

                    <div class="beintern-card-header">

                        <h5 class="beintern-card-title">

                            <i class="bi bi-pie-chart me-2"></i>

                            Estado dos estágios

                        </h5>

                    </div>

                    <div class="card-body text-center text-muted py-5">

                        <i class="bi bi-pie-chart fs-1 d-block mb-3"></i>

                        Dados ainda indisponíveis.

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
