export function validEmail(value: string) {
  return /^[\w-.]+@([\w-]+\.)+[\w-]{2,4}$/.test(value);
}
