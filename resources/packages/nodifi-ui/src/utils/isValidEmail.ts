/**
 * Checks if the provided string is a correctly formatted email
 *
 * @param value - The email input to be validated
 * @returns - Returns true if the provided string is a valid email
 */
export function isValidEmail(value: string) {
  return /^[\w-.]+@([\w-]+\.)+[\w-]{2,4}$/.test(value);
}
