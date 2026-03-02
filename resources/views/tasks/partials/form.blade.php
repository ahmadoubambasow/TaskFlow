{{-- Formulaire partagé entre create et edit --}}

<div class="mb3">
    <label class="form-label">Titre</label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
        value="{{ old('title', $task->title ?? '') }}">

    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">
        {{ old('description', $task->description ?? '') }}
    </textarea>
</div>

<button type="submit" class="btn btn-success m-2">
    Enregistrer
</button>

<a href="{{ route('tasks.index') }}"class="btn btn-secondary m-2">
    Retour
</a>