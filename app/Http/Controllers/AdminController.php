<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::active()->count(),
            'admin_users' => User::admins()->count(),
            'total_tasks' => Task::count(),
            'completed_tasks' => Task::byStatus('completed')->count(),
            'overdue_tasks' => Task::overdue()->count(),
        ];
        
        $recentUsers = User::latest()->limit(5)->get();
        $recentTasks = Task::with(['creator', 'assignee'])->latest()->limit(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentTasks'));
    }
    
    public function users(Request $request)
    {
        $query = User::query();
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        
        if ($request->filled('status')) {
            $active = $request->status === 'active';
            $query->where('is_active', $active);
        }
        
        $users = $query->withCount(['createdTasks', 'assignedTasks'])
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->all());
        
        return view('admin.users.index', compact('users'));
    }
    
    public function createUser()
    {
        return view('admin.users.create');
    }
    
    public function storeUser(UserRequest $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true),
        ]);
        
        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur créé avec succès!');
    }
    
    public function showUser(User $user)
    {
        $user->load(['createdTasks', 'assignedTasks']);
        $stats = $user->getTaskStats();
        
        return view('admin.users.show', compact('user', 'stats'));
    }
    
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }
    
    public function updateUser(UserRequest $request, User $user)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active'),
        ];
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        
        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Utilisateur mis à jour avec succès!');
    }
    
    public function destroyUser(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte!');
        }
        
        // Reassign tasks to the current admin before deletion
        $user->assignedTasks()->update(['assigned_to' => auth()->id()]);
        $user->createdTasks()->update(['created_by' => auth()->id()]);
        
        $user->delete();
        
        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur supprimé avec succès!');
    }
    
    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        
        $status = $user->is_active ? 'activé' : 'désactivé';
        
        return redirect()->back()
            ->with('success', "Utilisateur {$status} avec succès!");
    }
    
    public function tasks(Request $request)
    {
        $query = Task::with(['creator', 'assignee']);
        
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
        
        $tasks = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->all());
        
        $users = User::active()->get();
        
        return view('admin.tasks.index', compact('tasks', 'users'));
    }
}