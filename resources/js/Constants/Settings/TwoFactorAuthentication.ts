export const TwoFactorPages = {
  TwoFactorAuthentication: 'Two Factor Authentication',
} as const;

export type TwoFactorPagesType = keyof typeof TwoFactorPages;

export const CopyStatus = {
  Copy: 'Copy',
  Copied: 'Copied!',
} as const;

export type CopyStatusType = keyof typeof CopyStatus;
