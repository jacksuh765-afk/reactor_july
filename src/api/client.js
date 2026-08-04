const API_BASE = import.meta.env.VITE_API_BASE_URL;

function authHeaders() {
  const token = localStorage.getItem('market_token');
  return token ? { Authorization: `Bearer ${token}` } : {};
}

async function handle(res) {
  const data = await res.json().catch(() => ({}));
  if (!res.ok) {
    throw new Error(data.error || `Request failed (${res.status})`);
  }
  return data;
}

export async function getProducts() {
  const res = await fetch(`${API_BASE}/products.php`);
  return handle(res);
}

export async function createProduct(formData) {
  const res = await fetch(`${API_BASE}/products.php`, {
    method: 'POST',
    headers: authHeaders(),
    body: formData,
  });
  return handle(res);
}

export async function register({ name, email, password }) {
  const res = await fetch(`${API_BASE}/register.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name, email, password }),
  });
  return handle(res);
}

export async function login({ email, password }) {
  const res = await fetch(`${API_BASE}/login.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, password }),
  });
  return handle(res);
}

export async function logout() {
  const res = await fetch(`${API_BASE}/logout.php`, {
    method: 'POST',
    headers: authHeaders(),
  });
  return handle(res);
}

export async function fetchMe() {
  const res = await fetch(`${API_BASE}/me.php`, {
    headers: authHeaders(),
  });
  return handle(res);
}
