import {
  ApplicantSituationForm,
  ApplicantSituationFormCommercial,
  BaseDrawer,
  EditApplicantSituationDrawerProps,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { QuoteFormSchemaType } from '@/schemas';
import { Box, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const EditApplicantSituationDrawer = ({ onSave, isForBusiness = false }: EditApplicantSituationDrawerProps) => {
  const [, closeEditApplicantSituation, editApplicantSituationIsOpen] = useModal(
    Modal.QuoteResultsEditApplicantSituation
  );
  const { getValues } = useFormContext<QuoteFormSchemaType>();

  return (
    <BaseDrawer
      title={'Applicant Situation'}
      open={editApplicantSituationIsOpen}
      onClose={closeEditApplicantSituation}
      primaryAction={{
        text: 'Save',
        onClick: () => {
          onSave(getValues());
          closeEditApplicantSituation();
        },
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
