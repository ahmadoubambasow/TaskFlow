<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;

/**
 * Responsable des requetes HTTP.
 * Aucune logique métier ici.
 */

class TaskController extends Controller
{
    protected TaskService $taskService;

    /**
     * Injection du service
     */
    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * Affiche la liste des taches
     */
    public function index()
    {
        $tasks = $this->taskService->getAllTasks();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Enregistre une nouvelle tache
     */
    public function store(StoreTaskRequest $request)
    {
        $this->taskService->createTask($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tache ajoutée avec succès.');
    }

    /**
     * Affiche le formulaire de modificiation
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Met à jour une tache
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->taskService->updateTask($task, $request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tache modifiée avec succès.');
    }

    /**
     * Supprimer une tache
     */
    public function destroy(Task $task)
    {
        $this->taskService->deleteTask($task);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tache supprimée avec succès.');
    }

    /**
     * Marque une tache comme terminée
     */
    public function complete(Task $task)
    {
        $this->taskService->completeTask($task);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tache terminée avec succès.');
    }
    
}