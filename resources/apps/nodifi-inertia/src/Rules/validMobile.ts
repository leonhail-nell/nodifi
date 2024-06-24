export function validMobile(value: string): boolean {
  if (!value) {
    return false;
  }

  const strippedValue = value.replace(/[^0-9]+/g, '');

  return strippedValue.length === 10 && strippedValue.substring(0, 2) === '04';
}
