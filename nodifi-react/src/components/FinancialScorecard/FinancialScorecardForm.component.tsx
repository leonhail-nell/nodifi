import { FinancialScorecardDescription, FinancialScorecardTable } from '@/components';
import { transformFinancialDataResponse, useDebounce, useFinancialScorecard } from '@/hooks';
import { Stack } from '@mui/material';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { FinancialScorecardFormSchemaType } from './FinancialScorecard.schema';

export const FinancialScorecardForm = () => {
  const [formState, setFormState] = useState<{ input: FinancialScorecardFormSchemaType }>();

  const debouncedFormState = useDebounce(formState, 100);

  const { watch, handleSubmit, setValue } = useFormContext<{ input: FinancialScorecardFormSchemaType }>();

  const { data, isSuccess } = useFinancialScorecard(debouncedFormState);

  useEffect(() => {
    if (isSuccess && data) {
      setValue('input.periods', transformFinancialDataResponse(data));
    }
  }, [data, isSuccess, setValue]);

  useEffect(() => {
    const formWatch = watch(() => {
      handleSubmit((values) => {
        setFormState(values);
      })();
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmit]);

  return (
    <Stack spacing={2}>
      <FinancialScorecardDescription />
      <FinancialScorecardTable scorecardData={data} />
    </Stack>
  );
};
