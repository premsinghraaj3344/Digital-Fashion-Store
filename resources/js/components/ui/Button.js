/**
 * Button — Reusable UI component
 * No business logic. Pure presentation.
 */

const VARIANTS = {
  primary:   'bg-indigo-600 hover:bg-indigo-700 text-white',
  secondary: 'bg-gray-100 hover:bg-gray-200 text-gray-800',
  danger:    'bg-red-600 hover:bg-red-700 text-white',
  ghost:     'bg-transparent hover:bg-gray-100 text-gray-700',
  outline:   'border border-indigo-600 text-indigo-600 hover:bg-indigo-50',
};

const SIZES = {
  sm: 'px-3 py-1.5 text-sm',
  md: 'px-4 py-2 text-base',
  lg: 'px-6 py-3 text-lg',
};

/**
 * @param {Object} props
 * @param {string}   props.label
 * @param {Function} props.onClick
 * @param {'primary'|'secondary'|'danger'|'ghost'|'outline'} props.variant
 * @param {'sm'|'md'|'lg'} props.size
 * @param {boolean}  props.disabled
 * @param {boolean}  props.loading
 * @param {string}   props.type
 * @param {string}   props.className
 */
export function createButton({
  label,
  onClick,
  variant   = 'primary',
  size      = 'md',
  disabled  = false,
  loading   = false,
  type      = 'button',
  className = '',
  ariaLabel = null,
} = {}) {
  const btn = document.createElement('button');

  btn.type      = type;
  btn.disabled  = disabled || loading;
  btn.className = [
    'inline-flex items-center justify-center font-medium rounded-lg',
    'transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2',
    'disabled:opacity-50 disabled:cursor-not-allowed',
    VARIANTS[variant] || VARIANTS.primary,
    SIZES[size] || SIZES.md,
    className,
  ].join(' ');

  if (ariaLabel) btn.setAttribute('aria-label', ariaLabel);

  btn.innerHTML = loading
    ? `<svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
         <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
         <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
       </svg>${label}`
    : label;

  if (onClick) btn.addEventListener('click', onClick);

  return btn;
}
