<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');

Route::view('/sobre-mi', 'sobre-mi')->name('sobre-mi');

Route::view('/galeria', 'galeria')->name('galeria');

Route::view('/trabajos', 'trabajos')->name('trabajos');

Route::view('/proyectos', 'proyectos')->name('proyectos');

Route::view('/contacto', 'contacto')->name('contacto');