export const GroupLogoFallback = {
  nodifi: `${import.meta.env.VITE_S3_URL}/lender/img/lender-logo-nodifi.png`,
  lmgaf: `${import.meta.env.VITE_S3_url}/lender/img/lender-logo-lmgaf.png`,
} as const;

export type KeyOfGroupLogoFallback = keyof typeof GroupLogoFallback;

export const GroupLogoAcceptedFileType = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml'];

export const GroupLogoMaxSize = 512000; // 512KB
