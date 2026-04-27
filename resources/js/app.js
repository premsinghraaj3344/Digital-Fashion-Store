/**
 * Digital Fashion Store — PWA Entry Point
 */

import './bootstrap.js';
import { registerServiceWorker } from './pwa.js';
import { createHeader } from './components/layout/Header.js';
import { createNavbar } from './components/layout/Navbar.js';
import { createFeedList } from './components/features/feed/FeedList.js';

// ── Bootstrap App ─────────────────────────────────────────────────────────────
async function initApp() {
  const isAuthenticated = !!localStorage.getItem('auth_token');
  const user            = JSON.parse(localStorage.getItem('auth_user') || 'null');

  // Register Service Worker
  await registerServiceWorker();

  // Render layout
  const appRoot = document.getElementById('app');
  if (!appRoot) return;

  // Header
  const header = createHeader({ isAuthenticated, user, cartCount: 0 });
  appRoot.prepend(header);

  // Bottom Navbar (mobile)
  const navbar = createNavbar({ activeRoute: 'feed' });
  appRoot.appendChild(navbar);

  // Feed
  const feedContainer = document.getElementById('feed-container');
  if (feedContainer) {
    createFeedList({
      container:       feedContainer,
      isAuthenticated,
      onProductView:   (product) => navigateTo(`/products/${product.id}`),
      onAddToCart:     (product) => addToCart(product),
    });
  }

  // Handle auth logout event
  window.addEventListener('auth:logout', () => {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('auth_user');
    window.location.href = '/login';
  });
}

function navigateTo(path) {
  window.location.href = path;
}

function addToCart(product) {
  const cart = JSON.parse(localStorage.getItem('cart') || '[]');
  const existing = cart.find((i) => i.id === product.id);

  if (existing) {
    existing.quantity++;
  } else {
    cart.push({ ...product, quantity: 1 });
  }

  localStorage.setItem('cart', JSON.stringify(cart));
  window.dispatchEvent(new CustomEvent('cart:updated', { detail: { cart } }));
}

// Start
document.addEventListener('DOMContentLoaded', initApp);
