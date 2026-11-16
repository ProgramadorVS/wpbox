@extends('layouts.app', ['title' => __('Servicios y Precios')])

@section('content')
    <!-- Header morado con buen espacio libre -->
    <div class="header bg-gradient-primary pb-6 pt-5">
        <div class="container-fluid">
            <div class="header-body"></div>
        </div>
    </div>
    
    <!-- Contenedor con margen positivo o neutral para que baje y respire -->
    <div class="container-fluid mt--5">
        @livewire('appointments.doctor-servicios')
        @include('layouts.footers.auth')
    </div>
@endsection