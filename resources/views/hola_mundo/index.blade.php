@extends('adminlte::page')

@section('title', 'Dashboard')
<!-- el header es el body -->
<!--  esta vista se ve cuando se coloca hola_mundo en la url en vez de home -->
@section('content_header')
    <h1>Vista Hola mundo archivo index</h1>
@stop

@section('content')
<!-- se muestran los mensajes de la funcion mostrar_hola_mundo del controller -->
    <h1>{{ $mensaje }}</h1>
    <p>{{ $usuario }}</p>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <!-- <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script> -->
@stop