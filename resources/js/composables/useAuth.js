import { ref, computed } from 'vue';
import api from '../api.js';

function readStoredUser() {
  try {
    const raw = localStorage.getItem('auth_user');
    if (!raw || raw === 'undefined' || raw === 'null') {
      return null;
    }
    return JSON.parse(raw);
  } catch {
    localStorage.removeItem('auth_user');
    return null;
  }
}

function readStoredToken() {
  const raw = localStorage.getItem('auth_token');
  if (!raw || raw === 'undefined' || raw === 'null') {
    return null;
  }
  return raw;
}

const user = ref(readStoredUser());
const token = ref(readStoredToken());

export function useAuth() {
  const isAuthenticated = computed(() => Boolean(token.value));

  function setSession(newUser, newToken) {
    if (!newToken) {
      clearSession();
      return;
    }

    const normalizedUser = newUser ?? null;
    user.value = normalizedUser;
    token.value = newToken;

    localStorage.setItem('auth_token', newToken);
    if (normalizedUser) {
      localStorage.setItem('auth_user', JSON.stringify(normalizedUser));
    } else {
      localStorage.removeItem('auth_user');
    }
  }

  function clearSession() {
    user.value = null;
    token.value = null;
    localStorage.removeItem('auth_user');
    localStorage.removeItem('auth_token');
  }

  function extractAuthPayload(payload) {
    const root = payload?.data && typeof payload.data === 'object' && !Array.isArray(payload.data)
      ? { ...payload, ...payload.data }
      : payload;

    return {
      resolvedUser: root?.user ?? null,
      resolvedToken: root?.token ?? root?.access_token ?? null,
    };
  }

  async function login(form) {
    const { data } = await api.post('/login', form);
    const { resolvedUser, resolvedToken } = extractAuthPayload(data);
    setSession(resolvedUser, resolvedToken);
    return data;
  }

  async function register(form) {
    const { data } = await api.post('/register', form);
    const { resolvedUser, resolvedToken } = extractAuthPayload(data);
    setSession(resolvedUser, resolvedToken);
    return data;
  }

  async function logout() {
    try {
      if (token.value) {
        await api.post('/logout');
      }
    } finally {
      clearSession();
    }
  }

  return {
    user,
    token,
    isAuthenticated,
    login,
    register,
    logout,
    setSession,
    clearSession,
  };
}