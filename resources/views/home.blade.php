
@extends('layouts.app')

@section('title', 'Connect - Empregabilidade Inclusiva')

@section('content')

<section class="hero-connect">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">
                <span class="badge-connect">
                    EMPREGABILIDADE INCLUSIVA
                </span>

                <h1>
                    Talentos diferentes.<br>
                    <span>Oportunidades para todos.</span>
                </h1>

                <p>
                    Conectamos profissionais com deficiência
                    a empresas que valorizam talentos,
                    diversidade e acessibilidade.
                </p>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('jobs.index') }}" class="btn btn-connect">
                        Encontrar vagas
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-outline-connect">
                        Criar minha conta
                    </a>
                </div>
            </div>

            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="hero-card">
                    <div class="hero-icon">    <img src="{{ asset('images/connect-logo.png') }}"
         alt="Logo Connect"
         width="42"
         height="42"
         style="object-fit: contain;"></div>
                    <h3>Seu talento tem espaço aqui.</h3>
                    <p>
                        Um mercado de trabalho mais acessível
                        começa com oportunidades reais.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="features-connect">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Como o Connect funciona?</h2>
            <p>Uma plataforma feita para aproximar talentos e oportunidades.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <h3>01. Crie seu perfil</h3>
                    <p>
                        Apresente suas habilidades, experiências
                        e necessidades de acessibilidade.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <h3>02. Encontre oportunidades</h3>
                    <p>
                        Explore vagas compatíveis com seu perfil
                        profissional e suas necessidades.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <h3>03. Conecte-se</h3>
                    <p>
                        Candidate-se e acompanhe o andamento
                        das suas candidaturas.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="cta-connect">
    <div class="container text-center">
        <h2>Seu próximo passo começa aqui.</h2>
        <p>Descubra oportunidades e mostre seu potencial.</p>

        <a href="{{ route('jobs.index') }}" class="btn btn-connect">
            Explorar vagas
        </a>
    </div>
</section>

@endsection
