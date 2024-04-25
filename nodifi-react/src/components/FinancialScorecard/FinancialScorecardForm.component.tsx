import { FinancialScorecardDescription, FinancialScorecardReadOnly, FinancialScorecardTable } from '@/components';
import { transformFinancialDataResponse, useDebounce, useFinancialScorecard } from '@/hooks';
import { CalculatorsEnumsAggregationMethod, TypeOfCalculatorsEnumsAggregationMethod } from '@/types/enums';
import { Stack } from '@mui/material';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { FinancialScorecardFormSchemaType } from './FinancialScorecard.schema';

export const FinancialScorecardForm = ({ method }: { method?: TypeOfCalculatorsEnumsAggregationMethod | null }) => {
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
    <>
      {method === CalculatorsEnumsAggregationMethod.Automatic ? (
        <FinancialScorecardReadOnly />
      ) : (
        <Stack spacing={2}>
          <FinancialScorecardDescription />
          <FinancialScorecardTable scorecardData={data} />
        </Stack>
      )}
    </>
  );
};
