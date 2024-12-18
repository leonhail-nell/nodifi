export const VALID_FILE_TYPES = {
  'application/pdf': 'pdf',
  'text/csv': 'csv',
} as const;

type ValidFileType = keyof typeof VALID_FILE_TYPES;

export const isValidFileType = (type: string): type is ValidFileType => {
  return Object.keys(VALID_FILE_TYPES).includes(type);
};
