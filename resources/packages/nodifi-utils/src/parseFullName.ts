/**
 * Parses a fullName into first, middle, and last names.
 *
 * @param fullName - The fullName to parse
 * @returns - Returns the parsed firstName, middleName, and lastName.
 */
export const parseFullName = (fullName?: string) => {
  const parts = fullName?.trim().split(' ').filter(Boolean) ?? [];
  return {
    firstName: parts[0] ?? '',
    middleName: parts.length >= 3 ? parts[1] : '',
    lastName: parts.length === 2 ? parts[1] : parts.slice(2).join(' '),
  };
};
