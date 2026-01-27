export function formatAbnAcn(value?: string): string {
  const strippedValue = value?.replaceAll(' ', '').replaceAll('+', '');

  if (!strippedValue) return '';

  return strippedValue
    .split('')
    .reverse()
    .join('')
    .replace(/(\d{3})/g, '$1 ')
    .split('')
    .reverse()
    .join('')
    .trim();
}
