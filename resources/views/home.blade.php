@extends('layouts.app')
@section('title', 'Laravel 11 - Página de Inicio')
   
@push('css')
    <style>
        body {
            background-color: #85db9d;
        }

    </style>
@endpush     

@push('css')
    <style>
       body 
        {
            color: #471ecf;
        }
    </style>
@endpush  
@section('content')

    <div class="max-w-4xl mx-auto px-4">
        {{-- Aquí va el contenido de la página de inicio --}}

        <x-alert2 type="warning" class="mb-4">
            <x-slot name="title">
                ¡Atención!
            </x-slot>
            Este es un mensaje de advertencia.
        </x-alert2>

        <p>Hola mundo</p>
    </div>
@endsection