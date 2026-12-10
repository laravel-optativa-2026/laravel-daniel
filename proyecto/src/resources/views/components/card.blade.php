@props(['title', 'image'])

<div class="card">
    <h2>{{ $title }}</h2>
    <img src="{{ asset('assets/images/' . $image) }}" alt="{{ $title }}" width="128px">
    {{ $slot }}
</div>