export const AccountSettingsTabValue = {
  user: 'user',
  integrations: 'integrations',
  group: 'group',
} as const;

export const AccountSettingsTabs = [
  { text: 'User', value: AccountSettingsTabValue.user, to: '/settings/user' },
  { text: 'Integrations', value: AccountSettingsTabValue.integrations, to: '/settings/integrations' },
  { text: 'Group', value: AccountSettingsTabValue.group, to: '/settings/group' },
] as const;
