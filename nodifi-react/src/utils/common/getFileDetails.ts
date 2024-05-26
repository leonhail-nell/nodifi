/**
 * Retrieves an object containing the `filename` and the corresponding `extension` from a given file value.
 *
 *
 * @param file - File.
 * @returns An object containing the `filename` and its corresponding `extension`. If `file` is not found, `filename` and `extension` will be an empty string.
 */
export const getFileDetails = (file?: File) => {
  if (!file) return { filename: '', extension: '' };
  const [filename, extension] = file.name.split('.', 2);
  return { filename, extension: extension || '' };
};
