import { useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function Edit({ auth, task, users }) {
    const { data, setData, put, errors } = useForm({
        title: task.title || '',
        description: task.description || '',
        status: task.status || '',
        priority:'md',
        due_date: task.due_date ? task.due_date.split('T')[0] : '',
        assigned_to: task.assigned_to || auth.user.id,
    });

    const submit = (e) => {
        e.preventDefault();
        put(route('tasks.update', task.id));
    };

    return (
        <AuthenticatedLayout user={auth.user} header={<h2>Éditer la tâche</h2>}>
            <form onSubmit={submit} className="max-w-md mx-auto space-y-4 p-6 bg-white rounded shadow">
                <div>
                    <label>Titre</label>
                    <input
                        type="text"
                        value={data.title}
                        onChange={e => setData('title', e.target.value)}
                        className="border w-full px-2 py-1 rounded"
                    />
                    {errors.title && <p className="text-red-500">{errors.title}</p>}
                </div>

                <div>
                    <label>Description</label>
                    <textarea
                        value={data.description}
                        onChange={e => setData('description', e.target.value)}
                        className="border w-full px-2 py-1 rounded"
                    />
                    {errors.description && <p className="text-red-500">{errors.description}</p>}
                </div>

                <div>
                    <label>Status</label>
                    <select
                        value={data.status}
                        onChange={e => setData('status', e.target.value)}
                        className="border w-full px-2 py-1 rounded"
                    >
                        <option value="todo">To do</option>
                        <option value="doing">Doing</option>
                        <option value="done">Done</option>
                    </select>
                </div>

                <div>
                    <label>Date limite</label>
                    <input
                        type="date"
                        value={data.due_date}
                        onChange={e => setData('due_date', e.target.value)}
                        className="border w-full px-2 py-1 rounded"
                    />
                </div>

                <div>
                    <label>Assignée à</label>
                    <select
                        value={data.assigned_to}
                        onChange={e => setData('assigned_to', e.target.value)}
                        className="border w-full px-2 py-1 rounded"
                    >
                        {users.map(u => (
                            <option key={u.id} value={u.id}>{u.name}</option>
                        ))}
                    </select>
                </div>

                <button type="submit" className="px-4 py-2 bg-blue-500 text-white rounded">
                    Mettre à jour
                </button>
            </form>
        </AuthenticatedLayout>
    );
}
