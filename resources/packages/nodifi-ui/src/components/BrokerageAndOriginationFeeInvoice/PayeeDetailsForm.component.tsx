import { FieldWrapper, LayoutGrid } from '@/components';
import { PayeeDetailsFormSchemaType } from '@/schemas';
import { Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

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
              fieldId="brokerageAndOriginationFeeInvoiceAccountName"
              label="Account Name"
              error={!!errors.payeeDetailsForm?.accountName}
              errorMessage={errors.payeeDetailsForm?.accountName?.message}
              renderField={(error, id) => (
                <TextField
                  {...register('payeeDetailsForm.accountName')}
                  id={id}
                  error={error}
                  disabled={
                    !!accountName &&
                    !(typeof dirtyFields?.payeeDetailsForm === 'object' && dirtyFields?.payeeDetailsForm?.accountName)
                  }
                />
              )}
            />
            <FieldWrapper
              fieldId="brokerageAndOriginationFeeInvoiceBsb"
              label="Account BSB"
              error={!!errors.payeeDetailsForm?.accountBsb}
              errorMessage={errors.payeeDetailsForm?.accountBsb?.message}
              renderField={(error, id) => (
                <TextField
                  {...register('payeeDetailsForm.accountBsb')}
                  id={id}
                  error={error}
                  disabled={
                    !!accountBsb &&
                    !(typeof dirtyFields?.payeeDetailsForm === 'object' && dirtyFields?.payeeDetailsForm?.accountBsb)
                  }
                />
              )}
            />
            <FieldWrapper
              fieldId="brokerageAndOriginationFeeInvoiceAccountNumber"
              label="Account Number"
              error={!!errors.payeeDetailsForm?.accountNumber}
              errorMessage={errors.payeeDetailsForm?.accountNumber?.message}
              renderField={(error, id) => (
                <TextField
                  {...register('payeeDetailsForm.accountNumber')}
                  id={id}
                  error={error}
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
