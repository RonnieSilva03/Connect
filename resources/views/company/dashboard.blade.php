
@extends('layouts.app')

@section('title', 'Painel da empresa | Connect')

@section('content')
<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Painel da empresa</h1>
            <p class="text-muted">Olá, {{ $company->name }}! Gerencie suas oportunidades.</p>
        </div>

        <a href="{{ route('jobs.create') }}" class="btn btn-connect">
            + Publicar vaga
        </a>
    </div>

    <h3 class="mb-3">Suas vagas publicadas</h3>

    @forelse($jobs as $job)
        <div class="card p-4 mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5>{{ $job->title }}</h5>
                    <p class="text-muted mb-1">
                        {{ $job->location ?? 'Localização não informada' }}
                        · {{ $job->work_mode }}
                    </p>
                    <p class="mb-0">{{ $job->description }}</p>
                    <a href="{{ route('company.applicants', $job) }}"
   class="btn btn-connect mt-3">
    Ver candidatos
</a>
                </div>

                <span class="badge bg-success">Publicada</span>
            </div>
        </div>
    @empty
        <div class="card p-4 text-center">
            <p class="mb-2">Você ainda não publicou nenhuma vaga.</p>
            <a href="{{ route('jobs.create') }}">Publicar minha primeira vaga</a>
        </div>
    @endforelse

</div>
@endsection
