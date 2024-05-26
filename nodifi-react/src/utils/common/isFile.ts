/**
 * Checks if the provided value is a File type.
 *
 *
 *
 * @param value - unknown.
 * @returns - Returns true if the value matches type of file, false otherwise.
 */
export const isFile = (value: unknown): boolean => typeof window !== 'undefined' && value instanceof File;
