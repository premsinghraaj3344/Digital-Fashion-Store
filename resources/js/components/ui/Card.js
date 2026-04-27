/**
 * Card — Generic card container component
 */

/**
 * @param {Object} props
 * @param {string} props.className
 * @param {boolean} props.hoverable
 * @param {boolean} props.bordered
 */
export function createCard({
  className = '',
  hoverable = false,
  bordered  = false,
  children  = null,
} = {}) {
  const card = document.createElement('div');

  card.className = [
    'bg-white rounded-xl shadow-sm overflow-hidden',
    hoverable ? 'transition-transform duration-200 hover:-translate-y-1 hover:shadow-md cursor-pointer' : '',
    bordered  ? 'border border-gray-200' : '',
    className,
  ].filter(Boolean).join(' ');

  if (children) {
    if (typeof children === 'string') {
      card.innerHTML = children;
    } else if (children instanceof HTMLElement) {
      card.appendChild(children);
    }
  }

  return card;
}
