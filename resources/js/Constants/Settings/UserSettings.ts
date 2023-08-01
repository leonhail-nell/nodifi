export const UserSettingsPages = {
  User: 'User',
  Intergrations: 'Intergrations',
  Group: 'Group',
} as const;

export type UserSettingsPagesType = keyof typeof UserSettingsPages;
