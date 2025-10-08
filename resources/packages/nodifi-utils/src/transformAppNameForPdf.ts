/**
 * Sanitizes an app name for PDF use by removing non-alphanumeric characters,
 * converting to lowercase, and limiting to 32 characters.
 *
 * @param val - The application name to sanitize
 * @returns Sanitized lowercase alphanumeric string (max 32 chars)
 *
 * @example transformAppNameForPdf("My Applications Sample Name for testing only#!@") // "myapplicationssamplenamefortesti"
 */
export const transformAppNameForPdf = (val: string) =>
  val
    .replace(/[^a-zA-Z0-9]/g, '')
    .toLowerCase()
    .slice(0, 32);
