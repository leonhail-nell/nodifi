import type { CopyStatus, TwoFactorPages, UserSettingsPages } from '@/Constants';

export type TwoFactorPagesType = keyof typeof TwoFactorPages;
export type CopyStatusType = keyof typeof CopyStatus;
export type UserSettingsPagesType = keyof typeof UserSettingsPages;
