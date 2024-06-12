import {
  FinancialScorecardDescription,
  FinancialScorecardReadOnly,
  FinancialScorecardTable,
  UnsavedChangesDialog,
} from '@/components';
import { Modal } from '@/constants';
import { useFinancialScorecard, useModal } from '@/hooks';
import { FinancialScorecardFormSchemaType } from '@/schemas';
import { CalculatorsEnumsAggregationMethod, TypeOfCalculatorsEnumsAggregationMethod } from '@/types/enums';
import { Stack } from '@mui/material';
import { debounce } from 'lodash';
import { useCallback, useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';

export const FinancialScorecardForm = ({ method }: { method?: TypeOfCalculatorsEnumsAggregationMethod | null }) => {
  const [formState, setFormState] = useState<{ input: FinancialScorecardFormSchemaType }>();

  const {
    watch,
    handleSubmit,
    formState: { isDirty },
  } = useFormContext<{ input: FinancialScorecardFormSchemaType }>();

  const annualisedModal = useModal(Modal.FinancialScorecardAnnualiseData);
  const commentaryModal = useModal(Modal.FinancialScorecardComments);

  const [, , isOpen] = annualisedModal || commentaryModal;

  const { data } = useFinancialScorecard(formState);

  const handleSubmitForm = useCallback(() => {
    handleSubmit((values) => {
      setFormState(values);
    })();
  }, [handleSubmit]);

  useEffect(() => {
    if (isOpen) return;

    const formWatch = watch((_, { name }) => {
      if (name === 'input.numberOfPeriods' || name === 'input.toYear') {
        handleSubmitForm();
        return;
      }

      debounce(() => handleSubmitForm(), 100)();
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmitForm, isOpen]);

  return (
    <>
      {method === CalculatorsEnumsAggregationMethod.Automatic ? (
        <FinancialScorecardReadOnly />
      ) : (
        <Stack spacing={2}>
          <FinancialScorecardDescription />
          <FinancialScorecardTable
            scorecardData={data}
            annualisedDrawerMethods={annualisedModal}
            commentaryDrawerMethods={commentaryModal}
          />
          <UnsavedChangesDialog shouldBlock={isDirty} onNavigate={handleSubmitForm} />
        </Stack>
      )}
    </>
  );
};
