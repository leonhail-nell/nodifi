/**
 * Converts a string from PascalCase to sentence case. This function takes a PascalCase string,
 * adds a space before each uppercase letter, and capitalizes the first letter of the resulting sentence.
 * It's primarily used for transforming programming variable or class names into a more human-readable format.
 *
 * @param {string} pascalString - The PascalCase string to be converted into sentence case.
 * @returns {string} The sentence-cased string derived from the PascalCase input.
 *
 * @example
 * // Example usage:
 * const sentence = pascalToSentence("ThisIsAnExample");
 * // sentence would be "This Is An Example"
 */
export const pascalToSentence = (pascalString: string): string => {
  return pascalString
    .replace(/([A-Z])/g, ' $1')
    .replace(/^./, (str) => str.toUpperCase())
    .trim();
};
