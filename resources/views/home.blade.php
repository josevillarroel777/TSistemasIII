@extends('adminlte::page')

@section('title', 'Dashboard')
<!-- el header es el body -->
@section('content_header')
    <h1>Dashboard View Home</h1>
@stop

@section('content')
    <p>Bienvenido, HOLA MUNDO.</p>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop