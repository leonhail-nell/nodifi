/**
 * Checks if the provided string is a valid BSB number
 *
 * @param value - The BSB input to be validated
 * @returns - Returns true if the provided string is a valid BSB
 */
export const isValidBSB = (value: string): boolean => {
  const BSBRegex = /^([0-9]{6}|[0-9-\s]{7})$/;

  return BSBRegex.test(value);
};
