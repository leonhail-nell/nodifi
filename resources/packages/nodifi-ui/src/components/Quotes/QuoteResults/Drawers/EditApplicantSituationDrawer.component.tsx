import { Box, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { QuoteFormSchemaType } from '../../../../schemas';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { ApplicantSituationForm } from '../../ApplicantSituationForm.component';
import { ApplicantSituationFormCommercial } from '../../ApplicantSituationFormCommercial.component';

export interface EditApplicantSituationDrawerProps {
  isForBusiness?: boolean;
  onSave: (quote: QuoteFormSchemaType) => void;
}

export const EditApplicantSituationDrawer = ({ onSave, isForBusiness = false }: EditApplicantSituationDrawerProps) => {
  const [, closeEditApplicantSituation, editApplicantSituationIsOpen] = useModal(
    Modal.QuoteResultsEditApplicantSituation
  );
  const { getValues } = useFormContext<QuoteFormSchemaType>();

  const handleSave = useCallback(() => {
    onSave(structuredClone(getValues()));
  }, [getValues, onSave]);

  return (
    <BaseDrawer
      title={'Applicant Situation'}
      open={editApplicantSituationIsOpen}
      onClose={closeEditApplicantSituation}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: closeEditApplicantSituation,
        buttonProps: {
          variant: 'light',
        },
      }}
    >
      <Box marginBottom={3}>
        <Typography variant={'body1'}>Please provide some details about the applicant.</Typography>
      </Box>
      {isForBusiness ? <ApplicantSituationFormCommercial /> : <ApplicantSituationForm />}
    </BaseDrawer>
  );
};
