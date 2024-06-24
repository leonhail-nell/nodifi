/**
 * Generates a random alphanumeric ID of the specified length.
 *
 * @param length The length of the ID to be generated. Default is 8.
 * @returns The randomly generated ID.
 */
export function createId(length: number = 8) {
  const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
  const charsLength = chars.length;
  let id = '';

  for (let i = 0; i < length; i++) {
    id += chars.charAt(Math.floor(Math.random() * charsLength));
  }

  return id;
}
