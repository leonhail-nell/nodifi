import {
  BusinessApplicantAndDescription,
  DevelopmentCostsTable,
  OtherInputsForm,
  ProfitCalculationSummary,
  PropertiesTable,
} from '@/components';
import { useDebounce, useGetCalculatorApplicants, usePropertyDevelopmentFundingWorksheet } from '@/hooks';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { Stack } from '@mui/material';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const PropertyDevelopmentFundingWorksheetForm = () => {
  const { application } = useParams();
  const [formState, setFormState] = useState<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();
  const { data: existingBusinesses } = useGetCalculatorApplicants(
    application,
    CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet
  );

  const debouncedFormState = useDebounce(formState, 100);
  const { watch, handleSubmit } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();
  const { data } = usePropertyDevelopmentFundingWorksheet(debouncedFormState);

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
      <BusinessApplicantAndDescription existingBusinesses={existingBusinesses?.availableApplicants} />

      <Stack spacing={2}>
        <PropertiesTable propertyTotal={data?.propertyTotal} />

        <DevelopmentCostsTable developmentCostsTotal={data?.developmentCostsTotal} />

        <OtherInputsForm />

        <ProfitCalculationSummary
          grossRealisableValue={data?.propertyTotal?.grossRealisableValue}
          profitCalculations={data?.profitCalculations}
        />
      </Stack>
    </>
  );
};
