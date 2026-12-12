@extends('layouts.app')

@section('title', 'Publicar vaga | Connect')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="auth-card">
                <h2 class="mb-2">Publicar uma vaga</h2>
                <p class="text-muted mb-4">
                    Encontre profissionais e divulgue suas oportunidades.
                </p>

                <form action="{{ route('jobs.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Título da vaga</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Requisitos</label>
                        <textarea name="requirements" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Localização</label>
                        <input type="text" name="location" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Modelo de trabalho</label>
                        <select name="work_mode" class="form-select" required>
                            <option value="Presencial">Presencial</option>
                            <option value="Híbrido">Híbrido</option>
                            <option value="Remoto">Remoto</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Salário (opcional)</label>
                        <input type="number" name="salary" class="form-control" step="0.01">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Recursos de acessibilidade</label>
                        <textarea name="accessibility_resources"
                            class="form-control" rows="3"
                            placeholder="Ex.: ambiente acessível, intérprete de Libras..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-connect w-100">
                        Publicar vaga
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection