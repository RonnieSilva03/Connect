@extends('layouts.app')

@section('title', 'Vagas disponíveis | Connect')

@section('content')
<div class="container py-5">

    <h1 class="mb-2">Encontre sua oportunidade</h1>
    <p class="text-muted mb-4">
        Confira as vagas disponíveis e encontre uma oportunidade compatível com você.
    </p>

    <div class="row">
        @forelse($jobs as $job)
        <div class="col-md-6 mb-4">
            <div class="card p-4 h-100">
                <h4>{{ $job->title }}</h4>

                <p class="text-muted mb-2">
                    {{ $job->company->name }}
                </p>

                @auth
                @if(Auth::user()->role === 'candidate')
                <div class="mb-3">
                    @if(array_key_exists($job->id, $compatibilities) && $compatibilities[$job->id] !== null)
                    <span class="badge bg-success">
                        {{ $compatibilities[$job->id] }}% de compatibilidade
                    </span>
                    @else
                    <span class="badge bg-secondary">
                        Complete seu perfil para calcular a compatibilidade
                    </span>
                    @endif
                </div>
                @endif
                @endauth


                <p>
                    {{ $job->location ?? 'Localização não informada' }}
                    · {{ $job->work_mode }}
                </p>

                <p>
                    {{ \Illuminate\Support\Str::limit($job->description, 120) }}
                </p>

                <a href="{{ route('jobs.show', $job) }}"
                    class="btn btn-connect mt-auto">
                    Ver detalhes
                </a>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card p-4 text-center">
                Nenhuma vaga disponível no momento.
            </div>
        </div>
        @endforelse
    </div>

</div>
@endsection