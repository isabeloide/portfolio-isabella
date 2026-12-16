@extends('layouts.app')

@section('title', 'Proyectos | Isabella Bruni')

@section('content')

<section class="page-hero">

    <p class="eyebrow">IDEAS EN ACCIÓN</p>

    <h1>
        Proyectos con <span>propósito.</span>
    </h1>

    <p class="page-lead">
        Trabajos donde se encuentran la tecnología,
        la investigación y la creatividad.
    </p>

</section>

<section class="section project-list">

    <!-- PROYECTO AGROLINK -->

    <article class="project-card">

        <div class="project-index">
            01
        </div>

        <div class="project-content">

            <p class="eyebrow">
                TECNOLOGÍA · INTELIGENCIA ARTIFICIAL · AGRICULTURA
            </p>

            <h2>AgroLink</h2>

            <p>
                Un proyecto que propone utilizar una red de sensores
                y herramientas de inteligencia artificial para
                analizar las condiciones del suelo y brindar
                información útil para la producción agrícola.
            </p>

            <div class="tag-row">
                <span>Sensores</span>
                <span>Inteligencia artificial</span>
                <span>Innovación</span>
                <span>Sostenibilidad</span>
            </div>

        </div>

        <div class="project-image">
            <img
                src="{{ asset('images/proyecto-agrolink.png') }}"
                alt="Proyecto AgroLink"
            >
        </div>

    </article>

    <!-- DISEÑO Y COMUNICACIÓN -->

    <article class="project-card">

        <div class="project-index">
            02
        </div>

        <div class="project-content">

            <p class="eyebrow">
                DISEÑO · COMUNICACIÓN VISUAL
            </p>

            <h2>Diseño y comunicación</h2>

            <p>
                Participación en actividades escolares mediante
                la creación de piezas gráficas, identidades visuales
                y materiales de comunicación.
            </p>

            <div class="tag-row">
                <span>Diseño gráfico</span>
                <span>Identidad visual</span>
                <span>Creatividad</span>
            </div>

        </div>

        <div class="project-image">
            <img
                src="{{ asset('images/proyecto-diseno.jpeg') }}"
                alt="Proyecto de diseño y comunicación"
            >
        </div>

    </article>

</section>

@endsection