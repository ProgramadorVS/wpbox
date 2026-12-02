@extends('layouts.app')

@section('content')
    <div class="header pb-6 pt-5 pt-md-7">
        <div class="container-fluid">
            @livewire('appointments.doctores')
        </div>
    </div>
@endsection