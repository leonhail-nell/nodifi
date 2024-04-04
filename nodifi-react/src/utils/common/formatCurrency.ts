import currency from 'currency.js';

/**
 * Formats a currency value to the format `$ XXX,XXX.XX`
 *
 * @param value - The currency value to format.
 * @param precision - number of decimal places to round to.
 *
 * @returns The formatted currency value.
 */
export function formatCurrency(value?: currency | string | number, precision: number = 2): string {
  const formatPattern = {
    pattern: '! #',
    precision: precision,
  };

  return typeof value === 'string' || typeof value === 'number' || typeof value === 'undefined'
    ? currency(value || 0, formatPattern).format()
    : value.format(formatPattern);
}
