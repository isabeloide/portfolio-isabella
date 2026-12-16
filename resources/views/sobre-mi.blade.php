@extends('layouts.app')

@section('title', 'Sobre mí | Isabella Bruni')

@section('content')

<section class="page-hero">

    <p class="eyebrow">CONOCEME UN POCO MÁS</p>

    <h1>
        Detrás de las <span>ideas.</span>
    </h1>

    <p class="page-lead">
        Una mezcla de curiosidad, creatividad y ganas de aprender.
    </p>

</section>


<section class="about-layout section">

    <div class="about-photo">

        <img
            src="{{ asset('images/foto-isabella.jpeg') }}"
            alt="Isabella Bruni"
        >

        <span class="photo-caption">
            Isabella · 2026
        </span>

    </div>


    <div class="about-copy">

        <p class="eyebrow">HOLA, SOY ISABELLA</p>

        <h2>
            Me gusta crear, explorar y aprender.
        </h2>

        <p>
            Nací el 3 de noviembre de 2008 en Caracas, Venezuela.
            Actualmente estudio el Bachillerato Técnico en
            Informática en el Colegio San Ignacio de Loyola.
        </p>

        <p>
            Desde chica me llamó la atención la tecnología y,
            especialmente, el diseño. Elegí informática porque
            me permite aprender cómo funcionan las cosas y,
            al mismo tiempo, desarrollar ideas propias.
        </p>

        <p>
            Disfruto mucho del arte, la música, el cine y cualquier
            actividad que me permita experimentar y expresar
            mi creatividad.
        </p>

    </div>

</section>


<!-- INTERESES -->

<section class="values-section">

    <div class="section">

        <p class="eyebrow">LO QUE ME INSPIRA</p>

        <h2>
            Mis intereses <span>principales.</span>
        </h2>


        <div class="interest-grid">


            <article class="interest-card">

                <span>✳</span>

                <h3>Arte y diseño</h3>

                <p>
                    Me encanta pintar, ilustrar y experimentar
                    con distintas formas de expresión visual.
                </p>

            </article>


            <article class="interest-card">

                <span>⌘</span>

                <h3>Tecnología</h3>

                <p>
                    Me interesa aprender sobre informática
                    y descubrir cómo la tecnología puede
                    resolver problemas.
                </p>

            </article>


            <article class="interest-card">

                <span>♫</span>

                <h3>Música y cine</h3>

                <p>
                    La música y las películas son una fuente
                    constante de inspiración.
                </p>

            </article>


            <article class="interest-card">

                <span>✷</span>

                <h3>Creatividad</h3>

                <p>
                    Me gusta transformar ideas, referencias
                    y experiencias en algo propio.
                </p>

            </article>


        </div>

    </div>

</section>


<!-- META PERSONAL -->

<section class="section goal-banner">

    <p class="eyebrow">MIRANDO HACIA ADELANTE</p>

    <h2>
        Mi meta es estudiar <span>diseño gráfico</span>
        y seguir desarrollando mi creatividad.
    </h2>

</section>

@endsection