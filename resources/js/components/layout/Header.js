/**
 * Header — App header with navigation
 * Emits events for auth state changes.
 */

export function createHeader({ isAuthenticated = false, user = null, cartCount = 0 } = {}) {
  const header = document.createElement('header');
  header.className = 'sticky top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200';
  header.setAttribute('role', 'banner');

  header.innerHTML = `
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">

        <!-- Logo -->
        <a href="/" class="flex items-center gap-2 font-bold text-xl text-indigo-600" aria-label="Digital Fashion Store Home">
          <span aria-hidden="true">👗</span>
          <span class="hidden sm:block">FashionStore</span>
        </a>

        <!-- Search -->
        <div class="flex-1 max-w-md mx-4">
          <label for="search-input" class="sr-only">Search products</label>
          <div class="relative">
            <input
              id="search-input"
              type="search"
              placeholder="Search fashion..."
              class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-200 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
              aria-label="Search products"
            />
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
        </div>

        <!-- Actions -->
        <nav class="flex items-center gap-3" aria-label="User actions">
          <!-- Cart -->
          <a href="/cart" class="relative p-2 text-gray-600 hover:text-indigo-600 transition-colors" aria-label="Shopping cart">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            ${cartCount > 0 ? `
              <span class="absolute -top-1 -right-1 bg-indigo-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center" aria-label="${cartCount} items in cart">
                ${cartCount > 99 ? '99+' : cartCount}
              </span>
            ` : ''}
          </a>

          ${isAuthenticated ? `
            <!-- User menu -->
            <div class="relative" id="user-menu-container">
              <button
                id="user-menu-btn"
                class="flex items-center gap-2 p-1 rounded-full hover:bg-gray-100 transition-colors"
                aria-haspopup="true"
                aria-expanded="false"
                aria-label="User menu"
              >
                <img
                  src="${user?.avatar || `https://ui-avatars.com/api/?name=${encodeURIComponent(user?.name || 'U')}&background=6366f1&color=fff`}"
                  alt="${user?.name || 'User'}"
                  class="w-8 h-8 rounded-full object-cover"
                />
              </button>
            </div>
          ` : `
            <a href="/login" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition-colors">Login</a>
            <a href="/register" class="text-sm font-medium bg-indigo-600 text-white px-4 py-2 rounded-full hover:bg-indigo-700 transition-colors">Sign Up</a>
          `}
        </nav>
      </div>
    </div>
  `;

  // Search handler
  const searchInput = header.querySelector('#search-input');
  let searchTimeout;
  searchInput?.addEventListener('input', (e) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      header.dispatchEvent(new CustomEvent('search', { detail: { query: e.target.value }, bubbles: true }));
    }, 400);
  });

  return header;
}
