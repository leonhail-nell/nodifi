import {
  BusinessApplicantAndDescription,
  DevelopmentCostsTable,
  OtherInputsForm,
  ProfitCalculationSummary,
  PropertiesTable,
} from '@/components';
import { useGetCalculatorApplicants, usePropertyDevelopmentFundingWorksheet } from '@/hooks';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/schemas';
import { Stack } from '@mui/material';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { debounce } from 'lodash';
import { useCallback, useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const PropertyDevelopmentFundingWorksheetForm = () => {
  const { application } = useParams();
  const [formState, setFormState] = useState<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();
  const { data: existingBusinesses } = useGetCalculatorApplicants(
    application,
    CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet
  );

  const { watch, handleSubmit } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();
  const { data } = usePropertyDevelopmentFundingWorksheet(formState);

  const handleSubmitForm = useCallback(() => {
    handleSubmit(
      (values) => {
        setFormState(values);
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit]);

  useEffect(() => {
    const formWatch = watch(() => {
      debounce(() => handleSubmitForm(), 100)();
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmitForm]);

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
