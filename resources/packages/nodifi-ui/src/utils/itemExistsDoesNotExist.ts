/**
 * Checks if a given item exists in a list of conditions.
 *
 * This function determines whether a specified item is present within an array of strings (conditions).
 * If the item is not provided (undefined), it defaults to an empty string.
 *
 * @param {string[]} conditions - An array of string values representing conditions.
 * @param {string} [item] - The item to check for existence within the conditions. Optional.
 * @returns {boolean} - Returns true if the item exists in the conditions array, false otherwise.
 */
export const itemExists = (conditions: string[], item?: string | null) => conditions.includes(item || '');

/**
 * Checks if a given item does not exist in a list of conditions.
 *
 * This function determines whether a specified item is absent from an array of strings (conditions).
 * If the item is not provided (undefined), it defaults to an empty string.
 *
 * @param {string[]} conditions - An array of string values representing conditions.
 * @param {string} [item] - The item to check for non-existence within the conditions. Optional.
 * @returns {boolean} - Returns true if the item does not exist in the conditions array, false otherwise.
 */
export const itemDoesNotExist = (conditions: string[], item?: string | null) => !conditions.includes(item || '');
