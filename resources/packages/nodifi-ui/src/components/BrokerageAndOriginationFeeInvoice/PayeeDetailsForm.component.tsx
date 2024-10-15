import { FieldWrapper, LayoutGrid } from '@/components';
import { PayeeDetailsFormSchemaType } from '@/schemas';
import { Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const PayeeDetailsForm = () => {
  const {
    register,
    formState: { errors },
  } = useFormContext<{ payeeDetailsForm: PayeeDetailsFormSchemaType }>();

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
                <TextField {...register('payeeDetailsForm.accountName')} id={id} error={error} />
              )}
            />
            <FieldWrapper
              fieldId="brokerageAndOriginationFeeInvoiceBsb"
              label="Account BSB"
              error={!!errors.payeeDetailsForm?.accountBsb}
              errorMessage={errors.payeeDetailsForm?.accountBsb?.message}
              renderField={(error, id) => (
                <TextField {...register('payeeDetailsForm.accountBsb')} id={id} error={error} />
              )}
            />
            <FieldWrapper
              fieldId="brokerageAndOriginationFeeInvoiceAccountNumber"
              label="Account Number"
              error={!!errors.payeeDetailsForm?.accountNumber}
              errorMessage={errors.payeeDetailsForm?.accountNumber?.message}
              renderField={(error, id) => (
                <TextField {...register('payeeDetailsForm.accountNumber')} id={id} error={error} />
              )}
            />
          </LayoutGrid>
        </Typography>
      </Stack>
    </Stack>
  );
};
