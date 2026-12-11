# Tema 02: Blade

| | |
|---|---|
| **Fecha de inicio** | 10/12/2026 |
| **Fecha de fin** | 10/12/2026 |
| **Tiempo dedicado** | 4 horas |
| **Rama de Git** | `temaBlade` |

---

## 1. 🎯 Objetivo del tema

El objetivo del tema era practicar los diferentes aspectos de Blade y como con componentes y partials se pueden crear estructuras de código que pueden ser reutilizadas en un futuro por diferentes vistas y archivos.

---

## 2. 🛠️ Desarrollo paso a paso


### 2.1 Creación de estructura general
Primero, he creado una estructura general utilizando tanto partials como components

Fragmento de código relevante (landing.blade.php):

```bash
<!DOCTYPE html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>
        @yield('title')
    </title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        @include('_partials.footer')
    </footer>
</body>
</html>
```

![Captura mostrando la página inicial](img/temaBlade/primer_paso.JPG)

### 2.2 Modificando contactos

Añadimos una imagen que traemos como asset.

```bash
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

```

![Captura mostrando la página de contactos](img/temaBlade/segundo_paso.JPG)

### 2.3 Modificando servicios

Añadimos una imagen que estamos trayendo como asset desde el card.blade.php

```bash

@props(['title', 'image'])

<div class="card">
    <h2>{{ $title }}</h2>
    <img src="{{ asset('assets/images/' . $image) }}" alt="{{ $title }}" width="128px">
    {{ $slot }}
</div>

```

```bash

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

```

![Captura mostrando la página de servicios](img/temaBlade/tercer_paso.JPG)

---

## 3. 📋 Resumen de comandos utilizados

No se ha utilizado ningún comando, todo ha sido creado con la interfaz gráfica y visual de Visual Studio Code.

---

## 4. 🐞 Problemas encontrados y soluciones


### Problema 1: Variable no inicializada

**Qué estaba haciendo:** Estaba teniendo un error con la carta ya que en la teoría el código recomienda utilizar $content pero en ese momento de la práctica, los contenidos se encontraban en slots, por lo que había que usar &slot

**Error:**

```
Variable no inicializada
```

**Causa:** Por un error en el uso de variables que no existían

**Solución:** Invocar &slot


## 5. ✅ Resultado final



![Resultado final del tema](img/temaBlade/tercer_paso.JPG)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** A fragmentar el código en diferentes bloques reutilizables a través de difefrentes herramientas que ofrece Blade.
- **Qué me ha costado más:** Entender las diferencias entre @yield y @include.
- **Qué haría diferente / dudas pendientes:** Ninguna duda pendiente.