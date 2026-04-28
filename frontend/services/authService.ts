import api from '@/lib/axios';
import Cookies from 'js-cookie';

interface User {
  id: number;
  name: string;
  email: string;
}

interface AuthResponse {
  token: string;
  user: User;
}

interface LoginCredentials {
  email: string;
  password: string;
}

interface RegisterCredentials extends LoginCredentials {
  name: string;
  password_confirmation: string;
}

export const authService = {
  async login(credentials: LoginCredentials): Promise<AuthResponse> {
    const { data } = await api.post<AuthResponse>('/auth/login', credentials);

    // Salva o token em cookie com expiração de 1 dia
    // httpOnly: false porque precisamos ler no cliente
    Cookies.set('token', data.token, {
      expires: 1,
      sameSite: 'lax',
    });

    return data;
  },

  async register(credentials: RegisterCredentials): Promise<AuthResponse> {
    const { data } = await api.post<AuthResponse>('/auth/register', credentials);

    Cookies.set('token', data.token, {
      expires: 1,
      sameSite: 'lax',
    });

    return data;
  },

  async me(): Promise<User> {
    const { data } = await api.get<User>('/me');
    return data;
  },

  logout(): void {
    Cookies.remove('token');
    window.location.href = '/login';
  },

  async updateProfile(data: { name: string; email: string }): Promise<User> {
    const { data: response } = await api.put<User>('/profile', data);
    return response;
  },
};