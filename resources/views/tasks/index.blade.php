@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Liste des taches</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        + Nouvelle tache
    </a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>Titre</th>
            <th>Description</th>
            <th>Statut</th>
            <th widtg="250">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($tasks as $task )
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description }}</td>

                {{-- badge statut --}}
                <td>
                    @if ($task->status === 'completed')
                        <span class="badge bg-success">Terminé</span>
                    @else
                        <span class="badge bg-warning">En cours</span>
                    @endif
                </td>

                <td> 
                    {{-- Modifier --}} 
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">
                        Modifier
                    </a>

                    {{-- Supprimer --}}
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Supprimer cette tache ?')">
                            Supprimer
                        </button>
                    </form>

                    {{--  Marquer terminé --}}
                    @if($task->status !== 'completed')
                        <form action="{{ route('tasks.complete', $task) }}"
                            method="POST"
                            class="d-inline">
                            @csrf
                            @method('PATCH')
                        
                            <button class="btn btn-sm btn-success">
                                Terminer
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">Aucune tache enregistrée.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection