/**
 * Checks if a given keyword exists
 *
 * @param keyword - The word to find
 * @param text - The string to check if the keyword exists
 * @returns - Returns true if the keyword exists
 */
export const isKeywordPresent = (keyword: string, text: string) =>
  text.toLocaleLowerCase().includes(keyword.toLocaleLowerCase().trim());
