import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Inertia } from '@inertiajs/inertia';
import axios from 'axios'

export default function AdminDashboard({ auth, users = [], tasks = [] }) {
    const user = auth?.user ?? { name: 'Admin', id: 0 };

    const handleDelete=async(id)=>(

        await axios.delete(`/users-delete/${id}`)
        .then((response)=>{
            if(response.data.status == 200){
            router.visit('/dashboard'); 
            console.log(response)
            }
            
        })
        .catch((err)=>console.log(err))
        
    )
    const updateStatus = (taskId, status) =>
        Inertia.patch(route('tasks.updateStatus', taskId), { status }, { preserveScroll: true });

    const assignTask = (taskId, assignedTo) =>
        Inertia.patch(route('tasks.assign', taskId), { assigned_to: assignedTo }, { preserveScroll: true });

    return (
        <AuthenticatedLayout
            user={user}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>}
        >
            <Head title="Admin Dashboard" />

            <div className="py-12 space-y-6">
                {/* Liste des utilisateurs */}
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 className="font-bold text-lg mb-4">Utilisateurs</h3>
                        {users.length > 0 ? (
                            <ul className="list-disc pl-6 space-y-1">
                                {users.map((u) => (
                                    <div className='flex  items-center gap-4'>

                                    <li key={u.id}>
                                        {u.name} ({u.email}) - Rôle : {u.role ?? 'Utilisateur'}

                                        
                                    </li>
                                    <button className='text-red-400 cursor-pointer' onClick={()=> handleDelete(u.id)}>delete</button>
                                    </div>
                                    

                                    
                                ))}
                            </ul>
                        ) : (
                            <p className="text-gray-500">Aucun utilisateur trouvé.</p>
                        )}
                    </div>
                </div>

                {/* Liste des tâches */}
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 className="font-bold text-lg mb-4">Toutes les Tâches</h3>

                        {tasks.length > 0 ? (
                            <ul className="space-y-2">
                                {tasks.map((task) => (
                                    <li
                                        key={task.id}
                                        className="border p-3 rounded flex justify-between items-center"
                                    >
                                        <div>
                                            <strong>{task.title}</strong> - {task.status}
                                            {task.assignee ? ` (Assignée à : ${task.assignee.name})` : ' (Non assignée)'}
                                        </div>

                                        <div className="flex gap-2">
                                            {task.status !== 'completed' && (
                                                <>
                                                    {task.status === 'todo' && (
                                                        <button
                                                            onClick={() => updateStatus(task.id, 'in_progress')}
                                                            className="px-2 py-1 bg-blue-500 text-white rounded"
                                                        >
                                                            Marquer en cours
                                                        </button>
                                                    )}
                                                    {task.status === 'in_progress' && (
                                                        <button
                                                            onClick={() => updateStatus(task.id, 'completed')}
                                                            className="px-2 py-1 bg-green-500 text-white rounded"
                                                        >
                                                            Marquer terminé
                                                        </button>
                                                    )}
                                                </>
                                            )}

                                            <select
                                                onChange={(e) => assignTask(task.id, e.target.value)}
                                                value={task.assignee?.id || ''}
                                                className="border rounded px-2 py-1"
                                            >
                                                <option value="">Non assignée</option>
                                                {users.map((u) => (
                                                    <option key={u.id} value={u.id}>
                                                        {u.name}
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                    </li>
                                ))}
                            </ul>
                        ) : (
                            <p className="text-gray-500">Aucune tâche trouvée.</p>
                        )}
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
