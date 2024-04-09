import {
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  PercentageField,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const OtherInputsForm = () => {
  const {
    control,
    formState: { errors },
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  return (
    <>
      <Typography variant={'h3'}>Other Inputs</Typography>
      <LayoutGrid breakPoints={{ xs: 3 }} spacing={2}>
        <FieldWrapper
          fieldId={'sellingPercentage'}
          label={'Selling Costs'}
          error={!!errors.sellingPercentage}
          errorMessage={errors.sellingPercentage?.message}
          renderField={(error) => (
            <PercentageField
              control={control}
              id={`sellingPercentage`}
              name={`sellingPercentage`}
              placeholder={'0.00'}
              error={error}
            />
          )}
        />

        <FieldWrapper
          fieldId={'totalPresales'}
          label={'Total Pre-Sales'}
          error={!!errors.totalPresales}
          errorMessage={errors.totalPresales?.message}
          renderField={(error) => (
            <CurrencyField
              control={control}
              id={`totalPresales`}
              name={`totalPresales`}
              placeholder={'0.00'}
              error={error}
              decimalScale={2}
            />
          )}
        />
      </LayoutGrid>
    </>
  );
};
