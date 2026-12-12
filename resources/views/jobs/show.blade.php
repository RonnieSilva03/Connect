
@extends('layouts.app')

@section('title', $job->title . ' | Connect')

@section('content')
<div class="container py-5">

    <a href="{{ route('jobs.index') }}" class="text-decoration-none">
        ← Voltar para vagas
    </a>

    <div class="card p-4 mt-3">
        <h1>{{ $job->title }}</h1>

        <h5 class="text-muted">{{ $job->company->name }}</h5>

        <hr>

        <h5>Descrição</h5>
        <p>{{ $job->description }}</p>

        <h5>Requisitos</h5>
        <p>{{ $job->requirements ?: 'Não informado.' }}</p>

        <h5>Localização</h5>
        <p>{{ $job->location ?: 'Não informada.' }}</p>

        <h5>Modelo de trabalho</h5>
        <p>{{ $job->work_mode }}</p>

        <h5>Salário</h5>
        <p>
            {{ $job->salary ? 'R$ ' . number_format($job->salary, 2, ',', '.') : 'A combinar' }}
        </p>

        <h5>Recursos de acessibilidade</h5>
        <p>{{ $job->accessibility_resources ?: 'Não informado.' }}</p>

        @auth
            @if(Auth::user()->role === 'candidate')
                <form action="{{ route('applications.store', $job) }}" method="POST">
                    @csrf
                    <button class="btn btn-connect mt-3" type="submit">
                        Candidatar-se
                    </button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-connect mt-3">
                Entre para se candidatar
            </a>
        @endauth
    </div>

</div>
@endsection
