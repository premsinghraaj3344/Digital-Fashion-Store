/**
 * Loader — Loading state component
 */

export function createLoader({ size = 'md', className = '' } = {}) {
  const sizes = { sm: 'h-4 w-4', md: 'h-8 w-8', lg: 'h-12 w-12' };

  const wrapper = document.createElement('div');
  wrapper.className = `flex items-center justify-center ${className}`;
  wrapper.setAttribute('role', 'status');
  wrapper.setAttribute('aria-label', 'Loading');

  wrapper.innerHTML = `
    <svg class="animate-spin ${sizes[size] || sizes.md} text-indigo-600" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
    </svg>
    <span class="sr-only">Loading...</span>
  `;

  return wrapper;
}

export function createSkeletonCard() {
  const el = document.createElement('div');
  el.className = 'bg-white rounded-xl overflow-hidden animate-pulse';
  el.innerHTML = `
    <div class="bg-gray-200 h-64 w-full"></div>
    <div class="p-4 space-y-3">
      <div class="bg-gray-200 h-4 rounded w-3/4"></div>
      <div class="bg-gray-200 h-4 rounded w-1/2"></div>
      <div class="bg-gray-200 h-6 rounded w-1/3"></div>
    </div>
  `;
  return el;
}
