<?php

namespace App\Services;

use App\Interfaces\TaskRepositoryInterface;
use App\Models\Task;

class TaskService
{
    // Dépendance injectée via l'interface
    protected TaskRepositoryInterface $taskRepository;

    /**
     * Injection de dépendance
     */
    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    /**
     * Retourne toute les taches
     */
    public function getAllTasks()
    {
        return $this->taskRepository->all();
    }

    /**
     * Créer une nouvelle tache
     */
    public function createTask(array $data): Task
    {
        return $this->taskRepository->create($data);
    }

    /***
     * Met à jour une tache
     */
    public function updateTask(Task $task, array $data): Task
    {
        return $this->taskRepository->update($task, $data);
    }

    /**
     * Supprimer une tache
     */
    public function deleteTask(Task $task): bool
    {
        return $this->taskRepository->delete($task);
    }

    /**
     * Marque une tache comme terminée
     */
    public function completeTask(Task $task): Task
    {
        return $this->taskRepository->update($task, [
            'status' => 'completed'
        ]);
    }

}