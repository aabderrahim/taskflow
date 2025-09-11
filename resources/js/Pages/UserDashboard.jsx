import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import { Inertia } from '@inertiajs/inertia';

export default function UserDashboard({ auth, tasks = [] }) {
    const user = auth?.user ?? { name: 'Utilisateur', id: 0 };

    const updateStatus = (taskId, status) =>
        Inertia.patch(route('tasks.updateStatus', taskId), { status }, { preserveScroll: true });

    const assignToMe = (taskId) =>
        Inertia.patch(route('tasks.assign', taskId), { assigned_to: user.id }, { preserveScroll: true });

    const deleteTask = (taskId) => {
        if (confirm('Voulez-vous vraiment supprimer cette tâche ?')) {
            Inertia.delete(route('tasks.destroy', taskId), { preserveScroll: true });
        }
    };


    console.log('user',user)

    return (
        <AuthenticatedLayout
            user={user}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">User Dashboard</h2>}
        >
            <Head title="User Dashboard" />

            <div className="py-12 space-y-6">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="flex justify-between items-center mb-4">
                        <h3 className="font-bold text-lg">Mes Tâches</h3>
                        <button
                            onClick={() => Inertia.visit(route('tasks.create'))}
                            className="px-4 py-2 bg-blue-500 text-white rounded"
                        >
                            + Créer une tâche
                        </button>
                    </div>

                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        {tasks.length > 0 ? (
                            <ul className="space-y-2">
                                {tasks.map((task) => (
                                    <li
                                        key={task.id}
                                        className="border p-3 rounded flex justify-between items-center"
                                    >
                                        <div>
                                            <strong>{task.title}</strong> - {task.status}
                                            <br />
                                            <small className="text-gray-500">
                                                Créé par : {task.creator?.name ?? 'Inconnu'} | Status : {task.status}
                                            </small>
                                        </div>

                                        <div className="flex gap-2">
                                            {/* Changer statut */}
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

                                            {/* S'assigner */}
                                            {task.assigned_to !== user.id && (
                                                <button
                                                    onClick={() => assignToMe(task.id)}
                                                    className="px-2 py-1 bg-yellow-500 text-white rounded"
                                                >
                                                    S’assigner
                                                </button>
                                            )}

                                            {/* Modifier tâche */}
                                            <button
                                                onClick={() => Inertia.visit(route('tasks.edit', task.id))}
                                                className="px-2 py-1 bg-indigo-500 text-white rounded"
                                            >
                                                Éditer
                                            </button>

                                            {/* Supprimer tâche */}
                                            <button
                                                onClick={() => deleteTask(task.id)}
                                                className="px-2 py-1 bg-red-500 text-white rounded"
                                            >
                                                Supprimer
                                            </button>
                                        </div>
                                    </li>
                                ))}
                            </ul>
                        ) : (
                            <p className="text-gray-500">Aucune tâche assignée pour l’instant.</p>
                        )}
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
