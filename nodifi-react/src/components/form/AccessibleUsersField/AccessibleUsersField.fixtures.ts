export const GetAccessibleUsersResponse = [
  {
    id: 101,
    name: 'testing not in group',
    username: 'testing.not-in-group',
    email: 'testing.not-in-group@nodifi.com.au',
  },
  { id: 1, name: '', username: 'testing.admin', email: 'testing.admin@nodifi.com.au' },
  { id: 2, name: '', username: 'testing.tenant_app_manager', email: 'testing.tenant_app_manager@nodifi.com.au' },
  { id: 3, name: '', username: 'testing.app_viewer', email: 'testing.app_viewer@nodifi.com.au' },
  { id: 4, name: '', username: 'testing.user_manager', email: 'testing.user_manager@nodifi.com.au' },
  { id: 5, name: '', username: 'testing.group_app_manager', email: 'testing.group_app_manager@nodifi.com.au' },
  { id: 6, name: '', username: 'testing.group_app_support', email: 'testing.group_app_support@nodifi.com.au' },
  { id: 7, name: '', username: 'testing.group_user_manager', email: 'testing.group_user_manager@nodifi.com.au' },
  { id: 8, name: '', username: 'testing.user', email: 'testing.user@nodifi.com.au' },
] as const;
