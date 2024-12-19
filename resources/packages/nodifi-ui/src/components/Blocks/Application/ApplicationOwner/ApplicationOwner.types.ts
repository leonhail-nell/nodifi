import { LayoutGridProps } from '@/components';

export type ApplicationOwnerAccess = {
  isFetched: boolean;
  showGroups: boolean;
  showUser: boolean;
  canSelectSelf: boolean;
  users: App.Data.UserListData[];
  groups: App.Data.Groups.GroupListData[];
  defaultUserId: string;
  defaultUserGroupId: string;
};

export interface ApplicationOwnerProps {
  fieldBreakpoints?: LayoutGridProps['breakPoints'];
  otherUserFieldBreakpoints?: LayoutGridProps['breakPoints'];
  access: ApplicationOwnerAccess;
}
