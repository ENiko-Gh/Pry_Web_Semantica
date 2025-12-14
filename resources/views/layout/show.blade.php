@extends('layout.app')

@section('title', $doctor->name)

{{-- Se elimina todo el bloque JSON-LD que causa el conflicto --}}

@section('content')

<h1>Bienvenido a la aplicación de citas médicas </h1>
<h2>Perfil del Médico</h2>

@if(isset($doctor))
<p>Nombre: {{ $doctor->name }}</p>
<p>Email: {{ $doctor->email }}</p>
<p>Especialidad: {{ $doctor->specialty ?? 'General' }}</p>
<p>Teléfono: {{ $doctor->phone }}</p>
<p>Affiliation: {{ $doctor->affiliation }}</p>
<p>Nombre nombre affiliation: {{ $doctor->affiliation_name }}</p>
@else
<p>Lo sentimos, no pudimos encontrar los detalles de este médico.</p>
@endif
@stop