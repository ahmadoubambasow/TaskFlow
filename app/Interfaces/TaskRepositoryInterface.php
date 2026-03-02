<?php

namespace App\Interfaces;

use App\Models\Task;

interface TaskRepositoryInterface
{
    // Récupérer toutes les taches
    public function all();

    // Trouver une tache par ID
    public function find(int $id): ?Task;

    // Créer une tache
    public function create(array $data): Task;

    // Mettre à jour une tache
    public function update(Task $task, array $data): Task;

    // Supprimer une tache
    public function delete(Task $task);
}
