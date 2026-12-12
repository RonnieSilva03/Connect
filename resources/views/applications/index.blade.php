
@extends('layouts.app')

@section('title', 'Minhas candidaturas | Connect')

@section('content')
<div class="container py-5">

    <h1>Minhas candidaturas</h1>
    <p class="text-muted mb-4">
        Acompanhe suas inscrições nas oportunidades.
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning">
            {{ session('error') }}
        </div>
    @endif

    @forelse($applications as $application)
        <div class="card p-4 mb-3">
            <h4>{{ $application->job->title }}</h4>

            <p class="text-muted">
                {{ $application->job->company->name }}
            </p>

            <p>
                Localização: {{ $application->job->location ?? 'Não informada' }}
            </p>

            <p class="mb-0">
                Status:
                <strong>{{ $application->status }}</strong>
            </p>
        </div>
    @empty
        <div class="card p-4 text-center">
            <p>Você ainda não se candidatou a nenhuma vaga.</p>
            <a href="{{ route('jobs.index') }}">Explorar vagas</a>
        </div>
    @endforelse

</div>
@endsection
