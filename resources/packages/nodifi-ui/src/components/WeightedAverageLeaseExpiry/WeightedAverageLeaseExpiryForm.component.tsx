import { Stack } from '@mui/material';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { debounce } from 'lodash';
import { useEffect, useMemo, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useGetCalculatorApplicants, useWeightedAverageLeaseExpiry } from '../../hooks';
import { WeightedAverageLeaseExpiryFormSchemaType } from '../../schemas';
import { PropertiesAndLeasesTable } from './PropertiesAndLeasesTable.component';
import { WaleCalculation } from './WaleCalculation.component';
import { WaleNameAndDescription } from './WaleNameAndDescription.component';

export const WeightedAverageLeaseExpiryForm = () => {
  const { application } = useParams();
  const [formState, setFormState] = useState<{ input: WeightedAverageLeaseExpiryFormSchemaType }>();
  const { data: calculatorApplicants } = useGetCalculatorApplicants(
    application,
    CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry
  );

  const { handleSubmit, watch } = useFormContext<{ input: WeightedAverageLeaseExpiryFormSchemaType }>();

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(
          (data) => {
            setFormState(data);
          },
          (errors) => console.error('Form errors: ', errors)
        )();
      }, 200),
    [handleSubmit, setFormState]
  );

  const { data } = useWeightedAverageLeaseExpiry(formState);

  useEffect(() => {
    const formWatch = watch(() => {
      debouncedHandleSubmit();

      return;
    });

    return () => formWatch.unsubscribe();
  }, [watch, debouncedHandleSubmit]);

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
