import { FormControlLabel, Radio, RadioGroup } from '@mui/material';
import { useCallback, useState } from 'react';
import { useParams } from 'react-router-dom';
import { Modal } from '../../../constants';
import { useCopyAddressHistory, useCopyableAddressHistories, useModal } from '../../../hooks';
import { useNotifications } from '../../../providers/NotificationsProvider';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

interface CopyApplicantAddressHistoryDrawerProps {
  personId?: string;
}

export const CopyApplicantAddressHistoryDrawer = ({ personId }: CopyApplicantAddressHistoryDrawerProps) => {
  const { mutate: copyAddressHistory, isLoading: copyAddressHistoryIsLoading } = useCopyAddressHistory();
  const { addNotification } = useNotifications();
  const { application } = useParams();
  const people = useCopyableAddressHistories(application, personId);
  const [, close, isOpen] = useModal(Modal.PeopleCopyApplicantAddressHistory);
  const [selected, setSelected] = useState('');

  const handleCopyAddressHistory = useCallback(() => {
    if (!application || !personId) {
      return addNotification({
        title: 'Application or person ID is missing',
        severity: 'error',
      });
    }

    copyAddressHistory(
      {
        application,
        people: personId,
        personId: selected,
      },
      {
        onSuccess: close,
      }
    );
  }, [addNotification, selected, copyAddressHistory, application, personId, close]);

  const handleSave = useCallback(() => {
    handleCopyAddressHistory();
  }, [handleCopyAddressHistory]);

  const handleCancel = () => {
    close();
  };

  return (
    <BaseDrawer
      title={'Copy Person Address History'}
      open={isOpen}
      onClose={handleCancel}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          loading: copyAddressHistoryIsLoading,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleCancel,
      }}
      PaperProps={{ sx: { overflow: 'hidden', width: { xs: '100%', sm: '95%', md: '80%', lg: '35%', xl: '35%' } } }}
    >
      <FieldWrapper
        fieldId="copyFrom"
        label="Copy From"
        renderField={() => (
          <RadioGroup
            sx={{ paddingLeft: 1 }}
            value={selected}
            onChange={(_, value) => {
              setSelected(value);
            }}
          >
            {people?.data?.map((person) => (
              <FormControlLabel key={person.id} value={person.id} control={<Radio />} label={`${person.name}`} />
            ))}
          </RadioGroup>
        )}
      />
    </BaseDrawer>
  );
};
