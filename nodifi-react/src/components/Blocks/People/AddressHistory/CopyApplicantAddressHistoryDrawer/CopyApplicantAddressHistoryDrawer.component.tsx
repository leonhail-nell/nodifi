import { BaseDrawer, FieldWrapper } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { FormControlLabel, Radio, RadioGroup } from '@mui/material';
import { useState } from 'react';

export const CopyApplicantAddressHistoryDrawer = () => {
  const [, close, isOpen] = useModal(Modal.PeopleCopyApplicantAddressHistory);
  const [selected, setSelected] = useState('');

  const handleSave = () => {
    // TODO: perform mutation here
    close();
  };

  const handleCancel = () => {
    close();
  };

  return (
    <BaseDrawer
      title={'Copy Applicant Address History'}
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
            {/* TODO: Fetch options from backend */}
            {['Applicant 1'].map((applicant) => (
              <FormControlLabel key={applicant} value={applicant} control={<Radio />} label={applicant} />
            ))}
          </RadioGroup>
        )}
      />
    </BaseDrawer>
  );
};
