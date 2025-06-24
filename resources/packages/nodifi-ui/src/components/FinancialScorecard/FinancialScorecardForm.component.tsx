import { Stack } from '@mui/material';
import { CalculatorsEnumsAggregationMethod, TypeOfCalculatorsEnumsAggregationMethod } from '@nodifi/types';
import debounce from 'lodash/debounce';
import { useEffect, useMemo, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { Modal } from '../../constants';
import { useFinancialScorecard, useModal } from '../../hooks';
import { FinancialScorecardFormSchemaType } from '../../schemas';
import { FinancialScorecardDescription } from './FinancialScorecardDescription.component';
import { FinancialScorecardReadOnly } from './FinancialScorecardReadOnly.component';
import { FinancialScorecardTable } from './FinancialScorecardTable.component';
import { UnsavedChangesDialog } from './UnsavedChangesDialog.component';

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

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(
          (values) => {
            setFormState(values);
          },
          (errors) => console.error('Form errors: ', errors)
        )();
      }, 200),
    [handleSubmit, setFormState]
  );

  useEffect(() => {
    if (isOpen) return;

    const formWatch = watch(() => {
      debouncedHandleSubmit();

      return;
    });

    return () => formWatch.unsubscribe();
  }, [watch, debouncedHandleSubmit, isOpen]);

  return (
    <>
      {method === CalculatorsEnumsAggregationMethod.Automatic ? (
        <FinancialScorecardReadOnly scorecardData={data} />
      ) : (
        <Stack spacing={2}>
          <FinancialScorecardDescription />
          {data && (
            <FinancialScorecardTable
              scorecardData={data}
              annualisedDrawerMethods={annualisedModal}
              commentaryDrawerMethods={commentaryModal}
            />
          )}
          <UnsavedChangesDialog shouldBlock={isDirty} onNavigate={debouncedHandleSubmit} />
        </Stack>
      )}
    </>
  );
};
