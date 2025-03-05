import { PropertiesAndLeasesTable, WaleCalculation, WaleNameAndDescription } from '@/components';
import { useDebounce, useGetCalculatorApplicants, useWeightedAverageLeaseExpiry } from '@/hooks';
import { WeightedAverageLeaseExpiryFormSchemaType } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { Stack } from '@mui/material';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const WeightedAverageLeaseExpiryForm = () => {
  const { application } = useParams();
  const [formState, setFormState] = useState<{ input: WeightedAverageLeaseExpiryFormSchemaType }>();
  const { data: calculatorApplicants } = useGetCalculatorApplicants(
    application,
    CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry
  );
  const debouncedFormState = useDebounce(formState, 500);

  const { handleSubmit, watch } = useFormContext<{ input: WeightedAverageLeaseExpiryFormSchemaType }>();

  const { data } = useWeightedAverageLeaseExpiry(debouncedFormState);

  useEffect(() => {
    const formWatch = watch(() => {
      handleSubmit(
        (values) => {
          setFormState(values);
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmit]);

  return (
    <>
      <WaleNameAndDescription existingBusinesses={calculatorApplicants?.availableApplicants} />

      <Stack spacing={2}>
        <PropertiesAndLeasesTable leaseTotals={data?.leaseTotals} />

        <WaleCalculation waleTotal={data?.waleTotal} />
      </Stack>
    </>
  );
};
