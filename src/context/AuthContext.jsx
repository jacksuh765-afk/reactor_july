import { createContext, useContext, useEffect, useState } from 'react';
import * as api from '../api/client';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const token = localStorage.getItem('market_token');
    if (!token) {
      setLoading(false);
      return;
    }
    api
      .fetchMe()
      .then(({ user }) => setUser(user))
      .catch(() => localStorage.removeItem('market_token'))
      .finally(() => setLoading(false));
  }, []);

  async function login(credentials) {
    const { user, token } = await api.login(credentials);
    localStorage.setItem('market_token', token);
    setUser(user);
  }

  async function register(details) {
    const { user, token } = await api.register(details);
    localStorage.setItem('market_token', token);
    setUser(user);
  }

  async function logout() {
    try {
      await api.logout();
    } catch {
      // ignore network errors on logout
    }
    localStorage.removeItem('market_token');
    setUser(null);
  }

  return (
    <AuthContext.Provider value={{ user, loading, login, register, logout }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth must be used within AuthProvider');
  return ctx;
}
