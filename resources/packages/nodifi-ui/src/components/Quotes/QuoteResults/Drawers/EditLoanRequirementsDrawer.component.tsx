import { Box, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { QuoteFormSchemaType } from '../../../../schemas';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { LoanRequirementsForm } from '../../LoanRequirementsForm.component';

export interface EditLoanRequirementsDrawerProps {
  onSave: (quote: QuoteFormSchemaType) => void;
}

export const EditLoanRequirementsDrawer = ({ onSave }: EditLoanRequirementsDrawerProps) => {
  const [, closeEditLoanRequirements, editLoanRequirementsIsOpen] = useModal(Modal.QuoteResultsEditLoanRequirements);
  const { getValues } = useFormContext<QuoteFormSchemaType>();

  const handleSave = useCallback(() => {
    onSave(structuredClone(getValues()));
  }, [getValues, onSave]);

  return (
    <BaseDrawer
      title={'Loan Requirements'}
      open={editLoanRequirementsIsOpen}
      onClose={closeEditLoanRequirements}
      secondaryAction={{
        text: 'Cancel',
        onClick: closeEditLoanRequirements,
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
      }}
    >
      <Box marginBottom={3}>
        <Typography variant={'body1'}>Please enter the parameters for the loan.</Typography>
      </Box>
      <LoanRequirementsForm />
    </BaseDrawer>
  );
};
