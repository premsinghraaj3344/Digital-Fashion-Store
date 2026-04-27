/**
 * ErrorState — Error UI fallback component
 */

export function createErrorState({
  title   = 'Something went wrong',
  message = 'Please try again later.',
  onRetry = null,
  className = '',
} = {}) {
  const el = document.createElement('div');
  el.className = `flex flex-col items-center justify-center py-16 text-center ${className}`;
  el.setAttribute('role', 'alert');

  el.innerHTML = `
    <div class="text-5xl mb-4" aria-hidden="true">⚠️</div>
    <h3 class="text-lg font-semibold text-gray-900 mb-2">${title}</h3>
    <p class="text-gray-500 mb-6 max-w-sm">${message}</p>
  `;

  if (onRetry) {
    const btn = document.createElement('button');
    btn.className = 'px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors';
    btn.textContent = 'Try Again';
    btn.addEventListener('click', onRetry);
    el.appendChild(btn);
  }

  return el;
}

export function createEmptyState({
  icon    = '🛍️',
  title   = 'Nothing here yet',
  message = '',
  className = '',
} = {}) {
  const el = document.createElement('div');
  el.className = `flex flex-col items-center justify-center py-16 text-center ${className}`;

  el.innerHTML = `
    <div class="text-5xl mb-4" aria-hidden="true">${icon}</div>
    <h3 class="text-lg font-semibold text-gray-900 mb-2">${title}</h3>
    ${message ? `<p class="text-gray-500 max-w-sm">${message}</p>` : ''}
  `;

  return el;
}
