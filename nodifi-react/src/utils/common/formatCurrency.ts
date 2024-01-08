/**
 * Formats a currency value by removing the thousand separator.
 *
 * @param value - The currency value to format.
 * @returns The formatted currency value.
 */
export function formatCurrency(value: string): string {
  return value.replaceAll(',', '');
}
