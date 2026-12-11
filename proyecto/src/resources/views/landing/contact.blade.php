@extends('landing.layouts.landing')
@section('title', 'Contacto')
@section('header')
    <h1>Contacto</h1>
@endsection
@section('content')
    <img src="{{ asset('assets/images/alan.png') }}" alt="alan" width="256px">
        <ul class="contact-list">
            <li>Telefono: 334 6534 122</li>
            <li>Email: alanharper@twoandahalfman.com</li>
            <li>Dirección: California, Malibu Beach</li>
        </ul>
@endsection