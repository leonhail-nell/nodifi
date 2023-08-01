export const UserSettingsPages = {
  User: 'User',
  Integrations: 'Integrations',
  Group: 'Group',
} as const;

export type UserSettingsPagesType = keyof typeof UserSettingsPages;
