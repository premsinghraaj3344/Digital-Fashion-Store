/**
 * FeedList — Infinite-scroll feed container
 * Manages feed state and pagination.
 * Delegates rendering to FeedItem.
 */

import { createFeedItem } from './FeedItem.js';
import { createSkeletonCard } from '../../ui/Loader.js';
import { createErrorState, createEmptyState } from '../../ui/ErrorState.js';
import { feedService } from '../../../api/services/feedService.js';
import { productService } from '../../../api/services/productService.js';

export function createFeedList({
  container,
  isAuthenticated = false,
  onProductView,
  onAddToCart,
} = {}) {
  let page        = 1;
  let isLoading   = false;
  let hasMore     = true;
  let observer    = null;

  const grid     = document.createElement('div');
  grid.className = 'grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4';
  grid.setAttribute('role', 'list');

  const sentinel = document.createElement('div');
  sentinel.className = 'h-4';

  container.appendChild(grid);
  container.appendChild(sentinel);

  // Intersection Observer for infinite scroll
  observer = new IntersectionObserver(
    (entries) => {
      if (entries[0].isIntersecting && !isLoading && hasMore) {
        loadMore();
      }
    },
    { rootMargin: '200px' }
  );
  observer.observe(sentinel);

  async function loadMore() {
    if (isLoading || !hasMore) return;
    isLoading = true;

    // Show skeletons on first load
    if (page === 1) {
      showSkeletons(8);
    }

    try {
      const response = isAuthenticated
        ? await feedService.getFeed(page)
        : await feedService.getGuest(page);

      const { products, has_more } = response.data;

      if (page === 1) clearSkeletons();

      if (!products?.length && page === 1) {
        grid.appendChild(createEmptyState({
          icon:    '🛍️',
          title:   'No products yet',
          message: 'Check back soon for new arrivals.',
        }));
        return;
      }

      products.forEach((product) => {
        const item = createFeedItem({
          product,
          onLike:       (id) => handleLike(id),
          onView:       (p)  => onProductView?.(p),
          onAddToCart:  (p)  => onAddToCart?.(p),
        });
        item.setAttribute('role', 'listitem');
        grid.appendChild(item);
      });

      hasMore = has_more;
      page++;
    } catch (err) {
      if (page === 1) {
        clearSkeletons();
        grid.appendChild(createErrorState({
          message: err.message,
          onRetry: () => { page = 1; hasMore = true; loadMore(); },
        }));
      }
    } finally {
      isLoading = false;
    }
  }

  async function handleLike(productId) {
    try {
      await productService.like(productId);
    } catch (err) {
      console.warn('Like failed:', err.message);
    }
  }

  function showSkeletons(count) {
    for (let i = 0; i < count; i++) {
      const sk = createSkeletonCard();
      sk.dataset.skeleton = 'true';
      grid.appendChild(sk);
    }
  }

  function clearSkeletons() {
    grid.querySelectorAll('[data-skeleton]').forEach((el) => el.remove());
  }

  // Initial load
  loadMore();

  return {
    refresh: () => {
      grid.innerHTML = '';
      page    = 1;
      hasMore = true;
      loadMore();
    },
    destroy: () => observer?.disconnect(),
  };
}
