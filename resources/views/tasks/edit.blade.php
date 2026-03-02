@extends('layouts.app')

@section('content')

<h2>Modifié la tache</h2>

<form action="{{ route('tasks.update', $task) }}" method="POST">
    @csrf
    @method('PUT')

    @include('tasks.partials.form')
</form>

@endsection