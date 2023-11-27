/**
 * Format to Abn
 * ex. 51 824 753 556.
 */
export function formatAbn(str: string): string {
  return str
    .split('')
    .reverse()
    .join('')
    .replace(/(\d{3})/g, '$1 ')
    .split('')
    .reverse()
    .join('')
    .trim();
}

/**
 * Format to Acn
 * ex. 005 249 981.
 */
export function formatAcn(str: string): string {
  return str
    .split('')
    .reverse()
    .join('')
    .replace(/(\d{3})/g, '$1 ')
    .split('')
    .reverse()
    .join('')
    .trim();
}
