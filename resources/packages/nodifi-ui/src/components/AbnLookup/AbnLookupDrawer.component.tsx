import { AbnLookup, BaseDrawer } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';

export const AbnLookupDrawer = () => {
  const [, close, isOpen] = useModal(Modal.ABNLookupDrawer);
  return (
    <BaseDrawer
      open={isOpen}
      title={'Select ABN'}
      onClose={() => close()}
      secondaryAction={{
        text: 'Close',
        onClick: () => close(),
        buttonProps: {
          variant: 'light',
        },
      }}
      PaperProps={{ sx: { maxWidth: 1150 } }}
    >
      <AbnLookup />
    </BaseDrawer>
  );
};
