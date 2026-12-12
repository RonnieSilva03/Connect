@extends('layouts.app')

@section('title', 'Candidatos | Connect')

@section('content')
<div class="container py-5">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <a href="{{ route('company.dashboard') }}" class="text-decoration-none">
        ← Voltar ao painel
    </a>

    <h1 class="mt-3">Candidatos inscritos</h1>
    <p class="text-muted">
        Vaga: {{ $job->title }}
    </p>

    @forelse($applications as $application)
    <div class="card p-4 mb-3">
        <h5>{{ $application->candidate->user->name }}</h5>

        <p class="text-muted mb-2">
            {{ $application->candidate->user->email }}
        </p>

        <p class="mb-1">
            Área: {{ $application->candidate->area ?: 'Não informada' }}
        </p>

        <p class="mb-1">
            Formação: {{ $application->candidate->education ?: 'Não informada' }}
        </p>

        <p class="mb-2">
            Habilidades: {{ $application->candidate->skills ?: 'Não informadas' }}
        </p>

        <span class="badge bg-success">
            {{ $application->status }}
        </span>

        <form action="{{ route('company.applications.update', $application) }}"
            method="POST" class="mt-3">

            @csrf
            @method('PUT')

            <label class="form-label">Atualizar status</label>

            <div class="d-flex gap-2">
                <select name="status" class="form-select">
                    <option value="Enviada"
                        {{ $application->status === 'Enviada' ? 'selected' : '' }}>
                        Enviada
                    </option>

                    <option value="Em análise"
                        {{ $application->status === 'Em análise' ? 'selected' : '' }}>
                        Em análise
                    </option>

                    <option value="Aprovada"
                        {{ $application->status === 'Aprovada' ? 'selected' : '' }}>
                        Aprovada
                    </option>

                    <option value="Recusada"
                        {{ $application->status === 'Recusada' ? 'selected' : '' }}>
                        Recusada
                    </option>
                </select>

                <button type="submit" class="btn btn-connect">
                    Atualizar
                </button>
            </div>
        </form>

    </div>
    @empty
    <div class="card p-4 text-center">
        Ainda não existem candidatos para esta vaga.
    </div>
    @endforelse

</div>
@endsection