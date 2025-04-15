import { Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';

export const OtherInputsForm = () => {
  const {
    control,
    formState: { errors },
  } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();

  return (
    <>
      <Typography variant={'h3'}>Other Inputs</Typography>
      <LayoutGrid breakPoints={{ xs: 3 }} spacing={2}>
        <FieldWrapper
          fieldId={'sellingPercentage'}
          label={'Selling Costs'}
          error={!!errors.input?.sellingPercentage}
          errorMessage={errors.input?.sellingPercentage?.message}
          renderField={(error) => (
            <PercentageField
              control={control}
              id={`input.sellingPercentage`}
              name={`input.sellingPercentage`}
              placeholder={'0.00'}
              error={error}
            />
          )}
        />

        <FieldWrapper
          fieldId={'totalPresales'}
          label={'Total Pre-Sales'}
          error={!!errors.input?.totalPresales}
          errorMessage={errors.input?.totalPresales?.message}
          renderField={(error) => (
            <CurrencyField
              control={control}
              id={`input.totalPresales`}
              name={`input.totalPresales`}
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
