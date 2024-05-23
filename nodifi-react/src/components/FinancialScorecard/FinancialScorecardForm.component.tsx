import { FinancialScorecardDescription, FinancialScorecardReadOnly, FinancialScorecardTable } from '@/components';
import { Modal } from '@/constants';
import { useDebounce, useFinancialScorecard, useModal } from '@/hooks';
import { FinancialScorecardFormSchemaType } from '@/schemas';
import { CalculatorsEnumsAggregationMethod, TypeOfCalculatorsEnumsAggregationMethod } from '@/types/enums';
import { Stack } from '@mui/material';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';

export const FinancialScorecardForm = ({ method }: { method?: TypeOfCalculatorsEnumsAggregationMethod | null }) => {
  const [formState, setFormState] = useState<{ input: FinancialScorecardFormSchemaType }>();

  const debouncedFormState = useDebounce(formState, 100);

  const { watch, handleSubmit } = useFormContext<{ input: FinancialScorecardFormSchemaType }>();

  const annualisedModal = useModal(Modal.FinancialScorecardAnnualiseData);
  const drawerOpen = annualisedModal[2];

  const { data } = useFinancialScorecard(debouncedFormState);

  useEffect(() => {
    if (drawerOpen) return;

    const formWatch = watch((_, { type }) => {
      if (type !== 'change') return;

      handleSubmit((values) => {
        setFormState(values);
      })();
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmit, drawerOpen]);

  return (
    <>
      {method === CalculatorsEnumsAggregationMethod.Automatic ? (
        <FinancialScorecardReadOnly />
      ) : (
        <Stack spacing={2}>
          <FinancialScorecardDescription />
          <FinancialScorecardTable scorecardData={data} annualisedDrawerMethods={annualisedModal} />
        </Stack>
      )}
    </>
  );
};
