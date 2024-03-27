import { LayoutGridProps } from '@/components/common';

export interface ApplicationOwnerProps {
  fieldBreakpoints?: LayoutGridProps;
  otherUserFieldBreakpoints?: LayoutGridProps;
  groups: App.Data.Groups.GroupListData[];
  currentUserId: string;
  groupsFetching?: boolean;
  users: App.Data.UserListData[];
  usersFetching?: boolean;
  onSkip?: (value: boolean) => void;
}
