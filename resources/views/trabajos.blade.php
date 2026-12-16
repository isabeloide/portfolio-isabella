@extends('layouts.app')

@section('title', 'Mis trabajos | Isabella Bruni')

@section('content')

<section class="page-hero">

    <p class="eyebrow">MI LADO CREATIVO</p>

    <h1>
        Ideas hechas <span>visibles.</span>
    </h1>

    <p class="page-lead">
        Una selección de trabajos artísticos, gráficos y visuales.
    </p>

</section>

<section class="section">

    <div class="work-grid">

        <!-- PINTURA E ILUSTRACIÓN -->

        <article class="work-card">

            <div class="work-image">
                <img src="{{ asset('images/trabajo-1.jpeg') }}"
                     alt="Pintura e ilustración">
            </div>

            <div class="work-info">

                <div>
                    <p class="eyebrow">01 · ARTE</p>
                    <h3>Pintura e ilustración</h3>
                </div>

                <p>
                    Exploraciones de color, composición
                    y expresión personal.
                </p>

            </div>

        </article>

        <!-- DISEÑO GRÁFICO -->

        <article class="work-card">

            <div class="work-image">
                <img src="{{ asset('images/trabajo-2.jpeg') }}"
                     alt="Diseño gráfico">
            </div>

            <div class="work-info">

                <div>
                    <p class="eyebrow">02 · DISEÑO</p>
                    <h3>Diseño y comunicación</h3>
                </div>

                <p>
                    Propuestas gráficas para actividades
                    y proyectos escolares.
                </p>

            </div>

        </article>

        <!-- PROYECTOS PERSONALES -->

        <article class="work-card">

            <div class="work-image">
                <img src="{{ asset('images/trabajo-3.jpeg') }}"
                     alt="Proyectos personales">
            </div>

            <div class="work-info">

                <div>
                    <p class="eyebrow">03 · CREATIVIDAD</p>
                    <h3>Proyectos personales</h3>
                </div>

                <p>
                    Ideas y pruebas visuales que nacen
                    de la curiosidad.
                </p>

            </div>

        </article>

    </div>

</section>

@endsection