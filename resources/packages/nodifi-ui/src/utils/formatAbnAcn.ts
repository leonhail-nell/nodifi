export function formatAbnAcn(str: string): string {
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
