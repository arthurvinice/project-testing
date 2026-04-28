'use client';

import {
  createContext,
  useContext,
  useEffect,
  useState,
  ReactNode,
} from 'react';
import { authService } from '@/services/authService';
import Cookies from 'js-cookie';

interface User {
  id: number;
  name: string;
  email: string;
}

interface AuthContextType {
  user: User | null;
  isLoading: boolean;
  isAuthenticated: boolean;
  login: (email: string, password: string) => Promise<void>;
  logout: () => void;
  updateProfile: (data: { name: string; email: string }) => Promise<void>; 
}

const AuthContext = createContext<AuthContextType | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser]         = useState<User | null>(null);
  const [isLoading, setLoading] = useState(true);

  // Ao carregar a aplicação, verifica se já existe um token válido
  // Isso mantém o usuário "logado" mesmo após refresh da página
  useEffect(() => {
    const token = Cookies.get('token');

    if (!token) {
      setLoading(false);
      return;
    }

    authService.me()
      .then(setUser)
      .catch(() => {
        // Token expirado ou inválido — limpa tudo
        Cookies.remove('token');
        setUser(null);
      })
      .finally(() => setLoading(false));
  }, []);

  async function login(email: string, password: string): Promise<void> {
    const data = await authService.login({ email, password });
    setUser(data.user);
  }

  async function updateProfile(data: { name: string; email: string }): Promise<void> {
    const updatedUser = await authService.updateProfile(data);
    setUser(updatedUser); // atualiza o estado global com os novos dados
  }

  function logout(): void {
    authService.logout();
    setUser(null);
  }

  return (
    <AuthContext.Provider value={{
      user,
      isLoading,
      isAuthenticated: user !== null,
      login,
      logout,
      updateProfile
    }}>
      {children}
    </AuthContext.Provider>
  );
}

// Hook interno — não exportado diretamente
// useAuth (abaixo) é o que os componentes usam
export function useAuthContext() {
  const context = useContext(AuthContext);

  if (!context) {
    throw new Error('useAuthContext deve ser usado dentro de <AuthProvider>');
  }

  return context;
}