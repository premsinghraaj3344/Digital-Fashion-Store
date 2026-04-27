/**
 * FeedItem — Single product card in the feed
 * Single responsibility: render one product.
 * No business logic — uses callbacks for actions.
 */

import { createButton } from '../../ui/Button.js';

/**
 * @param {Object} props
 * @param {Object}   props.product
 * @param {Function} props.onLike
 * @param {Function} props.onView
 * @param {Function} props.onAddToCart
 */
export function createFeedItem({ product, onLike, onView, onAddToCart } = {}) {
  const el = document.createElement('article');
  el.className = 'bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200';
  el.setAttribute('aria-label', `Product: ${product.name}`);

  const image    = product.media?.[0]?.url || '/images/placeholder.jpg';
  const price    = product.sale_price || product.base_price;
  const hasDiscount = product.sale_price && product.sale_price < product.base_price;

  el.innerHTML = `
    <div class="relative">
      <img
        src="${image}"
        alt="${product.name}"
        class="w-full h-72 object-cover"
        loading="lazy"
      />
      ${hasDiscount ? `
        <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
          SALE
        </span>
      ` : ''}
      <button
        class="like-btn absolute top-3 right-3 bg-white/80 backdrop-blur-sm rounded-full p-2 hover:bg-white transition-colors"
        aria-label="Like ${product.name}"
        data-liked="false"
      >
        <svg class="w-5 h-5 text-gray-400 like-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
      </button>
    </div>

    <div class="p-4">
      <div class="flex items-start justify-between mb-1">
        <h3 class="font-semibold text-gray-900 text-sm leading-tight line-clamp-2 flex-1 mr-2">
          ${product.name}
        </h3>
      </div>

      <p class="text-xs text-gray-500 mb-3">${product.shop?.name || ''}</p>

      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="text-lg font-bold text-indigo-600">NPR ${Number(price).toLocaleString()}</span>
          ${hasDiscount ? `
            <span class="text-sm text-gray-400 line-through">NPR ${Number(product.base_price).toLocaleString()}</span>
          ` : ''}
        </div>

        <div class="flex items-center gap-1 text-xs text-gray-400">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
          ${product.view_count || 0}
        </div>
      </div>

      <div class="mt-3 add-to-cart-container"></div>
    </div>
  `;

  // Like button
  const likeBtn = el.querySelector('.like-btn');
  likeBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    const isLiked = likeBtn.dataset.liked === 'true';
    likeBtn.dataset.liked = String(!isLiked);
    const icon = likeBtn.querySelector('.like-icon');
    if (icon) {
      icon.setAttribute('fill', isLiked ? 'none' : 'currentColor');
      icon.classList.toggle('text-red-500', !isLiked);
      icon.classList.toggle('text-gray-400', isLiked);
    }
    onLike?.(product.id);
  });

  // Add to cart button
  const cartContainer = el.querySelector('.add-to-cart-container');
  if (cartContainer && onAddToCart) {
    const cartBtn = createButton({
      label:    'Add to Cart',
      variant:  'primary',
      size:     'sm',
      className: 'w-full',
      onClick:  () => onAddToCart(product),
    });
    cartContainer.appendChild(cartBtn);
  }

  // View on click
  el.addEventListener('click', () => onView?.(product));

  return el;
}
