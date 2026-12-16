@extends('layouts.app')

@section('title', 'Inicio | Isabella Bruni')

@section('content')

<section class="hero">

    <div class="hero-copy">

        <p class="eyebrow">PORTFOLIO PERSONAL · 2026</p>

        <h1>
            ¡Hola! Soy<br>
            <span>Isabella Bruni.</span>
        </h1>

        <p class="hero-text">
            Un espacio donde comparto un poco de quién soy,
            lo que me inspira y las cosas que me gusta crear.
        </p>

        <div class="hero-actions">

            <a class="button button-primary" href="{{ route('trabajos') }}">
                Ver mis trabajos
            </a>

            <a class="text-link" href="{{ route('sobre-mi') }}">
                Conoceme un poco más →
            </a>

        </div>

    </div>


    <div class="hero-image-wrap">

        <img
            src="{{ asset('images/foto-isabella.jpeg') }}"
            alt="Fotografía de Isabella Bruni"
            class="hero-image"
        >

        <span class="image-note">
            creatividad en proceso ✳
        </span>

    </div>

    <div class="hero-decoration">IB<span>.</span></div>

</section>


<!-- FRANJA DECORATIVA -->

<section class="intro-strip">

    <p>
        ARTE <span>✳</span>
        DISEÑO <span>✳</span>
        TECNOLOGÍA <span>✳</span>
        CREATIVIDAD
    </p>

</section>


<!-- PRESENTACIÓN -->

<section class="section section-home-about">

    <div>

        <p class="eyebrow">UN POCO SOBRE MÍ</p>

        <h2>
            Siempre hay algo<br>
            nuevo por <span>imaginar.</span>
        </h2>

    </div>

    <div class="section-description">

        <p>
            Soy estudiante del Bachillerato Técnico en Informática
            en el Colegio San Ignacio de Loyola. Me interesan
            especialmente el arte, el diseño y la tecnología,
            y disfruto encontrar formas de combinar esas áreas.
        </p>

        <a class="text-link" href="{{ route('sobre-mi') }}">
            Leer más sobre mí →
        </a>

    </div>

</section>


<!-- ACCESOS A LAS SECCIONES -->

<section class="section featured-section">

    <div class="section-heading">

        <p class="eyebrow">EXPLORÁ</p>

        <h2>
            Un vistazo a mi <span>mundo.</span>
        </h2>

    </div>


    <div class="feature-grid">


        <a class="feature-card feature-mint" href="{{ route('galeria') }}">

            <span class="card-number">01 / GALERÍA</span>

            <span class="feature-symbol">✳</span>

            <h3>
                Momentos<br>
                y fotografías
            </h3>

            <span class="card-arrow">↗</span>

        </a>


        <a class="feature-card feature-lilac" href="{{ route('trabajos') }}">

            <span class="card-number">02 / TRABAJOS</span>

            <span class="feature-symbol">✷</span>

            <h3>
                Arte, diseño<br>
                e ideas
            </h3>

            <span class="card-arrow">↗</span>

        </a>


        <a class="feature-card feature-yellow" href="{{ route('proyectos') }}">

            <span class="card-number">03 / PROYECTOS</span>

            <span class="feature-symbol">⌘</span>

            <h3>
                Ideas que se<br>
                hacen realidad
            </h3>

            <span class="card-arrow">↗</span>

        </a>


    </div>

</section>

@endsection