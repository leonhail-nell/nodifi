import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { SmsTemplateSearch } from './SmsTemplateSearch.component';

export interface SmsTemplateDrawerProps {
  isOpen: boolean;
  onClose: () => void;
  onTemplateClick?: (template: App.SMS.Data.Responses.Template) => void;
  templateCategories?: App.SMS.Data.Responses.TemplateCategory[];
}

export const SmsTemplateDrawer = ({
  isOpen,
  onClose,
  onTemplateClick,
  templateCategories = [],
}: SmsTemplateDrawerProps) => {
  return (
    <BaseDrawer
      data-testid={'sms-template-drawer'}
      open={isOpen}
      title={'Select Message Template'}
      onClose={onClose}
      disableContentPadding
    >
      <SmsTemplateSearch categories={templateCategories} onClick={onTemplateClick} />
    </BaseDrawer>
  );
};
