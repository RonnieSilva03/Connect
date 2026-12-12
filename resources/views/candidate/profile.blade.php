@extends('layouts.app')

@section('title', 'Meu perfil | Connect')

@section('content')
<div class="container py-5">

    <h1>Meu perfil profissional</h1>
    <p class="text-muted mb-4">
        Apresente suas habilidades e informe os recursos de acessibilidade
        que facilitam sua participação no ambiente de trabalho.
    </p>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card p-4">
        <form action="{{ route('candidate.update') }}" method="POST">
            @csrf
            @method('PUT')

            <h4 class="mb-3">Dados pessoais</h4>

            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" class="form-control"
                    value="{{ Auth::user()->name }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" class="form-control"
                    value="{{ Auth::user()->email }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Telefone</label>
                <input type="text" name="phone" class="form-control"
                    value="{{ old('phone', $candidate->phone) }}">
            </div>

            <hr class="my-4">

            <h4 class="mb-3">Informações profissionais</h4>

            <div class="mb-3">
                <label class="form-label">Formação</label>
                <input type="text" name="education" class="form-control"
                    placeholder="Ex.: Ensino médio completo"
                    value="{{ old('education', $candidate->education) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Área de interesse</label>
                <input type="text" name="area" class="form-control"
                    placeholder="Ex.: Tecnologia, Administração..."
                    value="{{ old('area', $candidate->area) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Habilidades</label>
                <textarea name="skills" class="form-control" rows="3"
                    placeholder="Ex.: Pacote Office, comunicação, programação...">{{ old('skills', $candidate->skills) }}</textarea>
            </div>

            <hr class="my-4">

            <h4 class="mb-2">Preferências de acessibilidade</h4>
            <p class="text-muted">
                Selecione os recursos que ajudam você no ambiente de trabalho.
            </p>

            @php
            $options = [
            'Leitor de tela',
            'Compatibilidade com ampliação de texto',
            'Intérprete de Libras',
            'Legendas em vídeos e reuniões',
            'Comunicação por texto',
            'Acessibilidade física e mobilidade',
            'Ambiente com poucos estímulos sensoriais',
            'Horários flexíveis',
            'Tecnologias assistivas',
            ];

            $selectedNeeds = old('accessibility_needs', $needs);
            $customNeeds = array_diff($needs, $options);
            @endphp
            

            <div class="row">
                @foreach($options as $option)
                <div class="col-md-6 mb-3">
                    <label class="d-flex align-items-center gap-2">
                        <input type="checkbox"
                            name="accessibility_needs[]"
                            value="{{ $option }}"
                            {{ in_array($option, $selectedNeeds) ? 'checked' : '' }}>
                        {{ $option }}
                    </label>
                </div>
                @endforeach
            </div>

            <div class="mt-3">
                <label class="form-label">
                    Outra necessidade ou preferência (opcional)
                </label>
                <input type="text" name="custom_need"
                    class="form-control"
                    placeholder="Descreva outro recurso necessário"
                    value="{{ old('custom_need', implode(', ', $customNeeds)) }}">
            </div>

            <button type="submit" class="btn btn-connect w-100 mt-4">
                Salvar perfil
            </button>
        </form>
    </div>

</div>
@endsection