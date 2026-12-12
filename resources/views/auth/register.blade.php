
@extends('layouts.app')

@section('title', 'Criar conta - Connect')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="auth-section">
    <div class="auth-card">
        <div class="text-center mb-4">
            <h1>Faça parte do Connect</h1>
            <p>Crie sua conta e encontre novas oportunidades.</p>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nome completo</label>
                <input type="text" name="name" class="form-control"
                    value="{{ old('name') }}" required>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email') }}" required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de conta</label>
                <select name="role" class="form-select" required>
                    <option value="">Selecione</option>
                    <option value="candidate">Candidato</option>
                    <option value="company">Empresa</option>
                </select>
                @error('role')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" name="password"
                    class="form-control" required>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Confirme sua senha</label>
                <input type="password" name="password_confirmation"
                    class="form-control" required>
            </div>

            <button type="submit" class="btn btn-connect w-100">
                Criar minha conta
            </button>
        </form>

        <p class="text-center mt-4">
            Já possui uma conta?
            <a href="{{ route('login') }}">Entrar</a>
        </p>
    </div>
</section>

@endsection
