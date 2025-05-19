export const PASSWORD_VALIDATION = {
  MIN_LENGTH: 12,
  UPPERCASE: /[A-Z]/,
  NUMBER: /\d/,
  SPECIAL_CHAR: /[^A-Za-z0-9]/,
} as const;
