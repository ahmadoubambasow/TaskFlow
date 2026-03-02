<?php 

namespace App\Repositories;

use App\Interfaces\TaskRepositoryInterface;
use App\Models\Task;

/**
 * Class responsable Uniquement de la communication avec la base de données
 */

class TaskRepository implements TaskRepositoryInterface
{
    /**
     * Retourne toutes les taches
     */
    public function all()
    {
        return Task::latest()->get();
    }


    /**
     * Trouver une tache par ID
     */
    public function find(int $id): ?Task
    {
        return Task::find($id);
    }

    /**
     * Créer une tache
     */
    public function create (array $data): Task
    {
        return Task::create($data);
    }

    /**
     * Mettre à jour une tache
     */
    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    /**
     * Supprimer une tache
     */
    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}

