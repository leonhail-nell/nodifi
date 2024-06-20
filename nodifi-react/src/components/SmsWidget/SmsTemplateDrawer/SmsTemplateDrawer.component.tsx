import { BaseDrawer, SmsTemplateSearch } from '@/components';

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
