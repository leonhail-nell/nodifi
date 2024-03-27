export interface AccountDefaultGroupEditProps {
  defaultGroup: App.Data.Groups.GroupData;
  groups: App.Data.Groups.GroupListData[];
  onSave: (data: App.Data.Groups.GroupListData | null) => void;
  groupsFetching?: boolean;
  saving?: boolean;
}
