import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { ApplicationNoteDetails } from './ApplicationNoteDetails.component';

type ApplicationNoteListDrawerProps = {
  note?: App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData;
};

export const ApplicationNoteListDrawer = ({ note }: ApplicationNoteListDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.ApplicationNoteDrawer);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Recent Activity'}
      onClose={() => close()}
      primaryAction={{
        text: 'Close',
        buttonProps: {
          variant: 'light',
        },
        onClick: () => close(),
      }}
    >
      <ApplicationNoteDetails note={note} />
    </BaseDrawer>
  );
};
