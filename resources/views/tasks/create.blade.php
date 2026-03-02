@extends('layouts.app')

@section('content')

<h2>Ajouter une tache</h2>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    @include('tasks.partials.form')
</form>

@endsection