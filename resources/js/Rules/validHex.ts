export function validHex(value: string) {
  return /^#[0-9A-F]{6}$/i.test(value);
}
