@extends('layouts.app')

@section('title', 'Galería | Isabella Bruni')

@section('content')

<section class="page-hero">

    <p class="eyebrow">FOTOS Y RECUERDOS</p>

    <h1>
        Pequeños <span>fragmentos.</span>
    </h1>

    <p class="page-lead">
        Una colección visual de momentos y personas que me inspiran.
    </p>

</section>


<section class="section">

    <div class="gallery-grid">


        <figure class="gallery-item gallery-tall">

            <img src="{{ asset('images/galeria-1.jpeg') }}"
                 alt="Fotografía 1">

            <figcaption>01</figcaption>

        </figure>


        <figure class="gallery-item">

            <img src="{{ asset('images/galeria-2.jpeg') }}"
                 alt="Fotografía 2">

            <figcaption>02</figcaption>

        </figure>


        <figure class="gallery-item">

            <img src="{{ asset('images/galeria-3.jpeg') }}"
                 alt="Fotografía 3">

            <figcaption>03</figcaption>

        </figure>


        <figure class="gallery-item">

            <img src="{{ asset('images/galeria-4.jpeg') }}"
                 alt="Fotografía 4">

            <figcaption>04</figcaption>

        </figure>


        <figure class="gallery-item">

            <img src="{{ asset('images/galeria-5.jpeg') }}"
                 alt="Fotografía 5">

            <figcaption>05</figcaption>

        </figure>


    </div>




</section>

@endsection