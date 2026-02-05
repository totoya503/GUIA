@extends('layouts.app')

@section('content')

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>NOMBRE</th>
            <th>PRECIO</th>
            <th>DESCRIPCION</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($productos as $producto)
        <tr>
            <th>{{ $producto->id }}</th>
            <th>{{ $producto->nombre }}</th>
            <th>{{ $producto->precio }}</th>
            <th>{{ $producto->descripcion }}</th>
        </tr>
        @endforeach
    </tbody>
</table>


@endsection

