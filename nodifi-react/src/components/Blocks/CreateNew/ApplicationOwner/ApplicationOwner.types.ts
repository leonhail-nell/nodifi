import { LayoutGridProps } from '@/components/common';

export interface ApplicationOwnerProps {
  fieldBreakpoints?: LayoutGridProps;
  otherUserFieldBreakpoints?: LayoutGridProps;
  groups: App.Data.Groups.GroupListData[];
  currentUser?: App.Data.UserData;
  groupsFetching?: boolean;
  users: App.Data.UserListData[];
  usersFetching?: boolean;
  onSkip?: () => void;
}
