/**
 * Shared HTTP API Client for Vidya Pradeepa Institute System.
 * All Teams (Admin/POS, Teacher, Student, Parent) should use this helper
 * so base URL, headers, and error handling stay consistent.
 */

const API_BASE_URL =
  import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api';

export async function apiRequest(path, options = {}) {
  const normalizedPath = path.startsWith('/') ? path : `/${path}`;

  const response = await fetch(`${API_BASE_URL}${normalizedPath}`, {
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(options.headers || {}),
    },
    ...options,
  });

  const isJson = response.headers
    .get('content-type')
    ?.includes('application/json');
  const payload = isJson ? await response.json() : await response.text();

  if (!response.ok) {
    const message =
      (typeof payload === 'object' && payload?.message) ||
      `Request failed with status ${response.status}`;
    throw new Error(message);
  }

  return payload;
}

export function checkSystemHealth() {
  return apiRequest('/health');
}
