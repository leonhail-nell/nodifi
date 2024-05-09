import lmgaf from '../../../public/assets/lender/img/lender-logo-lmgaf.png';
import nodifi from '../../../public/assets/lender/img/lender-logo-nodifi.png';

export const GroupLogoFallback = {
  nodifi: nodifi,
  lmgaf: lmgaf,
} as const;

export type KeyOfGroupLogoFallback = keyof typeof GroupLogoFallback;

export const GroupLogoAcceptedFileType = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml'];

export const GroupLogoMaxSize = 512000; // 512KB
