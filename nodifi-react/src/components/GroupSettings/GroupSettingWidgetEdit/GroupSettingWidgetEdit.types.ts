import { GroupSettingWidgetEditSchemaType } from '@/components';

export interface GroupSettingWidgetEditProps {
  onSubmit: (data: GroupSettingWidgetEditSchemaType) => void;
  widgetScript?: string;
  widgetTargets: string[];
  accessibleUsers: App.Data.UserListData[];
  widgets: App.Data.Groups.GroupWidgetData;
  owner?: App.Data.UserData;
}
