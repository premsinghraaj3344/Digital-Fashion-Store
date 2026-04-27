/**
 * Navbar — Bottom navigation for mobile (app-like)
 */

export function createNavbar({ activeRoute = 'feed' } = {}) {
  const nav = document.createElement('nav');
  nav.className = 'fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 safe-area-pb md:hidden';
  nav.setAttribute('role', 'navigation');
  nav.setAttribute('aria-label', 'Main navigation');

  const items = [
    { id: 'feed',    href: '/feed',    icon: '🏠', label: 'Feed' },
    { id: 'explore', href: '/explore', icon: '🔍', label: 'Explore' },
    { id: 'drops',   href: '/drops',   icon: '🔥', label: 'Drops' },
    { id: 'orders',  href: '/orders',  icon: '📦', label: 'Orders' },
    { id: 'profile', href: '/profile', icon: '👤', label: 'Profile' },
  ];

  nav.innerHTML = `
    <ul class="flex items-center justify-around h-16 px-2" role="list">
      ${items.map((item) => `
        <li role="listitem">
          <a
            href="${item.href}"
            class="flex flex-col items-center gap-0.5 px-3 py-2 rounded-lg transition-colors
              ${activeRoute === item.id ? 'text-indigo-600' : 'text-gray-500 hover:text-gray-900'}"
            aria-label="${item.label}"
            aria-current="${activeRoute === item.id ? 'page' : 'false'}"
          >
            <span class="text-xl" aria-hidden="true">${item.icon}</span>
            <span class="text-xs font-medium">${item.label}</span>
          </a>
        </li>
      `).join('')}
    </ul>
  `;

  return nav;
}
