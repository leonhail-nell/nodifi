import { BaseDrawer, FieldWrapper } from '@/components';
import { Modal } from '@/constants';
import { useCopyAddressHistory, useModal, useNode } from '@/hooks';
import { useApplicationPeople } from '@/hooks/CommercialLending/common/useApplicationPeople';
import { FormControlLabel, Radio, RadioGroup } from '@mui/material';
import { useCallback, useState } from 'react';
import { useParams } from 'react-router-dom';

export const CopyApplicantAddressHistoryDrawer = () => {
  const copyAddressHistory = useCopyAddressHistory();
  const { application, node: nodeId } = useParams();
  const people = useApplicationPeople(application);
  const node = useNode(application, nodeId);
  const [, close, isOpen] = useModal(Modal.PeopleCopyApplicantAddressHistory);
  const [selected, setSelected] = useState('');

  const handleCopyAddressHistory = useCallback(() => {
    if (!selected) return;

    copyAddressHistory.mutate(
      {
        application,
        people: node.data?.entity.id,
        personId: selected,
      },
      {
        onSuccess: close,
      }
    );
  }, [selected, copyAddressHistory, application, node.data?.entity.id, close]);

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
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleCancel,
      }}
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
              <FormControlLabel
                key={person.id}
                value={person.id}
                control={<Radio />}
                label={`${person.personalDetails.firstName} ${person.personalDetails.lastName}`}
              />
            ))}
          </RadioGroup>
        )}
      />
    </BaseDrawer>
  );
};
