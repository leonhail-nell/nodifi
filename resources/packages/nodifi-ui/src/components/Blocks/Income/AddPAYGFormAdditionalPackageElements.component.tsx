import { Stack, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { IndividualIncomeAdditionalPackageFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

export const AddPAYGFormAdditionalPackageElements = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<IndividualIncomeAdditionalPackageFormSchemaType>();

  return (
    <Stack spacing={1}>
      <Typography variant={'h5'}>Additional Package Elements</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Overtime Pay /month net'}
          fieldId={'overtimePay'}
          error={!!errors.individualIncomeAdditionalPackage?.overtimePay}
          errorMessage={errors.individualIncomeAdditionalPackage?.overtimePay?.message}
          renderField={(error) => (
            <CurrencyField
              id={'overtimePay'}
              error={error}
              placeholder={'0'}
              control={control}
              name={'individualIncomeAdditionalPackage.overtimePay'}
            />
          )}
        />

        <FieldWrapper
          label={'Bonus /month net'}
          fieldId={'bonus'}
          error={!!errors.individualIncomeAdditionalPackage?.bonus}
          errorMessage={errors.individualIncomeAdditionalPackage?.bonus?.message}
          renderField={(error) => (
            <CurrencyField
              id={'bonus'}
              error={error}
              placeholder={'0'}
              control={control}
              name={'individualIncomeAdditionalPackage.bonus'}
            />
          )}
        />

        <FieldWrapper
          label={'Commission /month net'}
          fieldId={'commission'}
          error={!!errors.individualIncomeAdditionalPackage?.commission}
          errorMessage={errors.individualIncomeAdditionalPackage?.commission?.message}
          renderField={(error) => (
            <CurrencyField
              id={'commission'}
              error={error}
              placeholder={'0'}
              control={control}
              name={'individualIncomeAdditionalPackage.commission'}
            />
          )}
        />

        <FieldWrapper
          label={'Work Allowance /month net'}
          fieldId={'workAllowance'}
          error={!!errors.individualIncomeAdditionalPackage?.workAllowance}
          errorMessage={errors.individualIncomeAdditionalPackage?.workAllowance?.message}
          renderField={(error) => (
            <CurrencyField
              id={'workAllowance'}
              error={error}
              placeholder={'0'}
              control={control}
              name={'individualIncomeAdditionalPackage.workAllowance'}
            />
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
