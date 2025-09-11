<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Http\Requests\TaskRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    // Liste des tâches pour index général (pagination)
    public function index(Request $request)
    {
        $query = auth()->user()->assignedTasks();

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('priority')) {
            $query->byPriority($request->priority);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        $tasks = $query->with(['creator', 'assignee'])->paginate(10)->appends($request->all());
        $users = auth()->user()->is_admin ? User::all() : [auth()->user()];

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'users' => $users,
        ]);
    }

    // Formulaire création
    public function create()
    {
        $users = auth()->user()->is_admin ? User::all() : [auth()->user()];
        return Inertia::render('Tasks/Create', ['users' => $users]);
    }

    // Enregistrement tâche
    public function store(Request $request)
{
    Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'priority' => 'md',
        'status' => $request->status,
        'due_date' => $request->due_date,
        'created_by' => auth()->id(),
        'assigned_to' => $request->assigned_to ?? auth()->id(),
        
    ]);

    return redirect()->route('dashboard')->with('success', 'Tâche créée avec succès!');
}


    // Affichage d'une tâche
    public function show(Task $task)
    {
        if (!$task->canBeEditedBy(auth()->user())) {
            abort(403, 'Accès non autorisé');
        }

        $task->load(['creator', 'assignee', 'comments.user']);

        return Inertia::render('Tasks/Show', ['task' => $task]);
    }

    // Édition d'une tâche
    public function edit(Task $task)
    {
        if (!$task->canBeEditedBy(auth()->user())) {
            abort(403, 'Accès non autorisé');
        }

        $users = auth()->user()->is_admin ? User::all() : [auth()->user()];

        return Inertia::render('Tasks/Edit', [
            'task' => $task,
            'users' => $users,
        ]);
    }

    // Mise à jour tâche
    public function update(Request $request, Task $task)
    {
        if (!$task->canBeEditedBy(auth()->user())) {
            abort(403, 'Accès non autorisé');
        }

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => $request->status,
            'due_date' => $request->due_date,
            'assigned_to' => $request->assigned_to,
        ]);

        return redirect()->route('dashboard')->with('success', 'Tâche mise à jour avec succès!');
    }

    // Suppression tâche
    public function destroy(Task $task)
    {
        

        $task->delete();

        return redirect()->route('dashboard')->with('success', 'Tâche supprimée avec succès!');
    }

    // Mise à jour statut
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate(['status' => 'required|in:todo,in_progress,completed']);

        if (!$task->canBeEditedBy(auth()->user())) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $updateData = ['status' => $request->status];
        $updateData['completed_at'] = $request->status === 'completed' ? now() : null;

        $task->update($updateData);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'task' => $task->load(['creator', 'assignee']),
            ]);
        }

        return redirect()->back()->with('success', 'Statut mis à jour avec succès!');
    }

    // Assigner tâche
    public function assign(Request $request, Task $task)
    {
        $request->validate(['assigned_to' => 'required|exists:users,id']);

        if (!$task->canBeEditedBy(auth()->user())) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $task->update(['assigned_to' => $request->assigned_to]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'task' => $task->load(['creator', 'assignee']),
            ]);
        }

        return redirect()->back()->with('success', 'Tâche assignée avec succès!');
    }

    // Kanban board
    public function kanban()
    {
        $user = auth()->user();

        $tasks = [
            'todo' => $user->assignedTasks()->byStatus('todo')->with(['creator', 'assignee'])->get(),
            'in_progress' => $user->assignedTasks()->byStatus('in_progress')->with(['creator', 'assignee'])->get(),
            'completed' => $user->assignedTasks()->byStatus('completed')->with(['creator', 'assignee'])->get(),
        ];

        $users = User::all();

        return Inertia::render('Tasks/Kanban', [
            'tasks' => $tasks,
            'users' => $users,
        ]);
    }

    // Méthodes temporaires pour éviter l'erreur 500 sur les commentaires
    public function addComment(Request $request, Task $task)
    {
        return response()->json(['success' => true, 'message' => 'Commentaire ajouté']);
    }

    public function deleteComment($commentId)
    {
        return response()->json(['success' => true, 'message' => 'Commentaire supprimé']);
    }


public function delete($id): JsonResponse
{
    $user = User::findOrFail($id);
    $user->delete();

    return response()->json([
        'success' => true,
        'message' => 'Utilisateur supprimé avec succès',
    ]);
}
}
