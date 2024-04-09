import {
  BusinessApplicantAndDescription,
  DevelopmentCostsTable,
  OtherInputsForm,
  ProfitCalculationSummary,
  PropertiesTable,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { useDebounce, useExistingBusinesses, usePropertyDevelopmentFundingWorksheet } from '@/hooks';
import { Stack } from '@mui/material';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const PropertyDevelopmentFundingWorksheetForm = () => {
  const { application } = useParams();
  const [formState, setFormState] = useState<PropertyDevelopmentFundingWorksheetSchemaType>();
  const debouncedFormState = useDebounce(formState, 200);

  const { watch, handleSubmit } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const { data } = usePropertyDevelopmentFundingWorksheet(debouncedFormState);
  const { data: existingBusinesses } = useExistingBusinesses(application);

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
      <BusinessApplicantAndDescription existingBusinesses={existingBusinesses} />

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
