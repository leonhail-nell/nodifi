/**
 * Checks if a given value is a number and type narrows appropriately
 *
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 * BOOP
 *
 * Notes:
 * - NaN is not number
 * - undefined
 *
 * @param value - The value to check
 * @returns - Returns true if the value is a number
 */
export const isNumber = (value?: unknown): value is number => typeof value === 'number' && !isNaN(value);
