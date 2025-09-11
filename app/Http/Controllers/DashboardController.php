<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        
        // Admin
        
        
        if ($user->role === 'admin') {
            return Inertia::render('AdminDashboard', [
                'auth' => ['user' => $user],
                'users' => User::all(),
                'tasks' => Task::with(['creator', 'assignee'])->get(),
            ]);
        }

        // Utilisateur standard
        $tasks = method_exists($user, 'assignedTasks') ? $user->assignedTasks()->with(['creator', 'assignee'])->get() : [];

        return Inertia::render('UserDashboard', [
            'auth' => ['user' => $user],
            'tasks' => $tasks,
            'user'=>$request->user()
        ]);
    }
}
