import { GroupSettingColorEditSchemaType } from '@/components';

export interface GroupSettingColorEditProps {
  theme: App.Data.ThemeData;
  group: App.Data.Groups.GroupData;
  saving: boolean;
  onSave: (data: GroupSettingColorEditSchemaType) => void;
  onReset: () => void;
}
