@extends('layouts.app')

@section('title', 'Comunidade BeIntern')
@section('body-class', 'beintern-social')

@section('content')

@php
    $accessUrl = auth()->check()
        ? route('dashboard')
        : route('login');

    $accessLabel = auth()->check()
        ? 'Meu painel'
        : 'Entrar';

    $image = function ($name) {
        foreach (['webp', 'png', 'jpg'] as $extension) {
            foreach (['images/portal/social/', 'images/portal/'] as $directory) {
                $path = $directory.$name.'.'.$extension;

                if (is_file(public_path($path))) {
                    return asset($path);
                }
            }
        }

        return null;
    };

    $stories = [
        ['No terreno', 'actividades', 'geo-alt', 'actividades'],
        ['Formação', 'aprendizagem', 'mortarboard', 'agenda'],
        ['Experiências', 'estagios', 'briefcase', 'programa'],
        ['Comunidade', 'actividades', 'people', 'feed'],
    ];

    $navigation = [
        ['Feed', 'house-door', 'feed'],
        ['Notícias', 'newspaper', 'feed'],
        ['Actividades', 'camera', 'actividades'],
        ['Oportunidades', 'briefcase', 'oportunidades'],
        ['Convénios', 'building', 'convenios'],
        ['Formação', 'mortarboard', 'agenda'],
        ['Galeria', 'images', 'galeria'],
        ['Perguntas frequentes', 'question-circle', 'faq'],
    ];
@endphp

@include('portal.partials.navbar')

<div class="social-layout">

    {{-- MENU LATERAL ESQUERDO --}}

    @include('portal.partials.sidebar')

    {{-- FEED CENTRAL --}}

    @include('portal.partials.feed')

    {{-- PAINEL LATERAL DIREITO --}}

    @include('portal.partials.right-sidebar')

</div>

@endsection
