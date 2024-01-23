import currency from 'currency.js';

/**
 * Formats a currency value to the format `$ XXX,XXX.XX`
 *
 * @param value - The currency value to format.
 * @returns The formatted currency value.
 */
export function formatCurrency(value?: currency | string | number): string {
  const formatPattern = {
    pattern: '! #',
  };

  return typeof value === 'string' || typeof value === 'number' || typeof value === 'undefined'
    ? currency(value || 0).format(formatPattern)
    : value.format(formatPattern);
}
