
@extends('layouts.app')

@section('title', 'Entrar - Connect')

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
            <h1>Bem-vindo de volta!</h1>
            <p>Entre na sua conta para continuar.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Senha</label>
                <input type="password" name="password"
                    class="form-control" required>
            </div>

            <button type="submit" class="btn btn-connect w-100">
                Entrar
            </button>
        </form>

        <p class="text-center mt-4">
            Ainda não possui conta?
            <a href="{{ route('register') }}">Cadastre-se</a>
        </p>
    </div>
</section>

@endsection
