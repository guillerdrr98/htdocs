@extends('layouts.master')
@section('content')
    <div class="row">
        <div class="col-sm-4">
            <img src="{{ $pelicula['poster'] }}" style="height: 380px; width: auto; max-width: 100%;" alt="{{ $pelicula['title'] }}" />
        </div>
        <div class="col-sm-8">
            <h2>{{ $pelicula['title'] }}</h2>
            <p><strong>Año:</strong> {{ $pelicula['year'] }}</p>
            <p><strong>Director:</strong> {{ $pelicula['director'] }}</p>
            <p><strong>Resumen:</strong> {{ $pelicula['synopsis'] }}</p>

            @if ($pelicula['rented'])
                <p><strong>Estado:</strong> Película actualmente alquilada.</p>
                <a href="#" class="btn btn-danger">Devolver película</a>
            @else
                <p><strong>Estado:</strong> Película disponible.</p>
                <a href="#" class="btn btn-primary">Alquilar película</a>
            @endif

            <a href="{{ url('/catalog/edit/' . $id) }}" class="btn btn-warning">Editar película</a>
            <a href="{{ url('/catalog') }}" class="btn btn-secondary">Volver al listado</a>
        </div>
    </div>
@endsection