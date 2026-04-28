'use client';

import { useState } from 'react';
import { useAuth } from '@/hooks/useAuth';

export default function ProfilePage() {
    const { user, updateProfile } = useAuth();

    const [name, setName]     = useState(user?.name ?? '');
    const [email, setEmail]   = useState(user?.email ?? '');
    const [success, setSuccess] = useState('');
    const [error, setError]   = useState('');
    const [loading, setLoading] = useState(false);

    async function handleSubmit(e: React.FormEvent) {
        e.preventDefault();
        setError('');
        setSuccess('');
        setLoading(true);

        try {
            await updateProfile({ name, email });
            setSuccess('Perfil atualizado com sucesso!');
        } catch (err: any) {
            setError(err.response?.data?.message ?? 'Erro ao atualizar perfil.');
        } finally {
            setLoading(false);
        }
    }

    return (
        <div>
            <h1>Meu Perfil</h1>

            {success && <p style={{ color: 'green' }}>{success}</p>}
            {error   && <p style={{ color: 'red'   }}>{error}</p>}

            <form onSubmit={handleSubmit}>
                <input
                    type="text"
                    value={name}
                    onChange={e => setName(e.target.value)}
                    placeholder="Nome"
                />

                <input
                    type="email"
                    value={email}
                    onChange={e => setEmail(e.target.value)}
                    placeholder="E-mail"
                />

                <button type="submit" disabled={loading}>
                    {loading ? 'Salvando...' : 'Salvar'}
                </button>
            </form>
        </div>
    );
}