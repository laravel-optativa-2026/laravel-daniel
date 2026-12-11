
@extends('landing.layouts.landing')
@section('title', 'Servicios')

@section('header')
    <h1>Servicios</h1>
@endsection

@section('content')
    <x-card title="Bilbao" image="bilbao.png">
        <p>Precio: 600€</p>
        <p>Días: 5</p>
        <a href="https://www.bilbao.eus/cs/Satellite?pagename=Bilbaonet/Page/BIO_preHome"> Página oficial </a>
    </x-card>

    <x-card title="Granada" image="granada.png">
        <p>Precio: 700€</p>
        <p>Días: 7</p>
        <a href="https://turismo.granada.org/es"> Página oficial </a>
    </x-card>

    <x-card title="Santiago" image="santiago.png">
        <p>Precio: 900€</p>
        <p>Días: 5</p>
        <a href="https://santiagodecompostela.gal/es"> Página oficial </a>
    </x-card>
@endsection