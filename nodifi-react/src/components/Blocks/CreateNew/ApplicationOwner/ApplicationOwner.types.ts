import { LayoutGridProps } from '@/components/common';

export type ApplicationOwnerAccess = {
  isFetched: boolean;
  showGroups: boolean;
  showUser: boolean;
  users: App.Data.UserListData[];
  groups: App.Data.Groups.GroupListData[];
};

export interface ApplicationOwnerProps {
  fieldBreakpoints?: LayoutGridProps;
  otherUserFieldBreakpoints?: LayoutGridProps;
  access: ApplicationOwnerAccess;
}
