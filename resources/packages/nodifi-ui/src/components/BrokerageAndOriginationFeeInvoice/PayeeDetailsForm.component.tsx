import { Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { PayeeDetailsFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const PayeeDetailsForm = () => {
  const {
    register,
    watch,
    formState: { errors, dirtyFields },
  } = useFormContext<{ payeeDetailsForm: PayeeDetailsFormSchemaType }>();

  const accountName = watch('payeeDetailsForm.accountName');
  const accountBsb = watch('payeeDetailsForm.accountBsb');
  const accountNumber = watch('payeeDetailsForm.accountNumber');

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <Typography variant={'h4'}>
          Payee Details
          <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <FieldWrapper
              fieldId="accountName"
              label="Account Name"
              error={!!errors.payeeDetailsForm?.accountName}
              errorMessage={errors.payeeDetailsForm?.accountName?.message}
              renderField={(error) => (
                <TextField
                  id={'accountName'}
                  error={error}
                  {...register('payeeDetailsForm.accountName')}
                  disabled={
                    !!accountName &&
                    !(typeof dirtyFields?.payeeDetailsForm === 'object' && dirtyFields?.payeeDetailsForm?.accountName)
                  }
                />
              )}
            />
            <FieldWrapper
              fieldId="accountBsb"
              label="Account BSB"
              error={!!errors.payeeDetailsForm?.accountBsb}
              errorMessage={errors.payeeDetailsForm?.accountBsb?.message}
              renderField={(error) => (
                <TextField
                  id={'accountBsb'}
                  error={error}
                  {...register('payeeDetailsForm.accountBsb')}
                  disabled={
                    !!accountBsb &&
                    !(typeof dirtyFields?.payeeDetailsForm === 'object' && dirtyFields?.payeeDetailsForm?.accountBsb)
                  }
                />
              )}
            />
            <FieldWrapper
              fieldId="accountNumber"
              label="Account Number"
              error={!!errors.payeeDetailsForm?.accountNumber}
              errorMessage={errors.payeeDetailsForm?.accountNumber?.message}
              renderField={(error) => (
                <TextField
                  id={'accountNumber'}
                  error={error}
                  {...register('payeeDetailsForm.accountNumber')}
                  disabled={
                    !!accountNumber &&
                    !(typeof dirtyFields?.payeeDetailsForm === 'object' && dirtyFields?.payeeDetailsForm?.accountNumber)
                  }
                />
              )}
            />
          </LayoutGrid>
        </Typography>
      </Stack>
    </Stack>
  );
};
