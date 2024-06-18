import { BaseDrawer, SmsTemplateSearch } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';

export interface SmsTemplateDrawerProps {
  templateCategories: App.SMS.Data.Responses.TemplateCategory[];
}

export const SmsTemplateDrawer = ({ templateCategories }: SmsTemplateDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.SmsTemplateDrawer);

  return (
    <BaseDrawer
      data-testid={'sms-template-drawer'}
      open={isOpen}
      title={'Select Message Template'}
      onClose={() => close()}
      disableContentPadding
    >
      <SmsTemplateSearch categories={templateCategories} />
    </BaseDrawer>
  );
};
