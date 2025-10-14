import { Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { FieldWrapper } from '../../../..';
import { PepperConsumerSchemaType } from '../../../../../schemas/LenderSpecificData.schema';

export const DirectDebitSection = () => {
  const {
    register,
    formState: { errors },
  } = useFormContext<PepperConsumerSchemaType>();

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
      <Stack spacing={2} maxWidth={230} width={'100%'}>
        <Typography variant="h3">Direct Debit</Typography>
        <Typography color="text.secondary">
          The bank account details listed here will be used for loan repayments.
        </Typography>
      </Stack>

      <Stack direction={{ sm: 'column', md: 'row' }} flexGrow={1} spacing={3}>
        <FieldWrapper
          fieldId={'accountName'}
          label={'Account Name'}
          error={!!errors?.accountName}
          errorMessage={errors?.accountName?.message}
          renderField={(error) => <TextField id={'accountName'} {...register('accountName')} error={error} />}
        />
        <FieldWrapper
          fieldId={'accountBsb'}
          label={'BSB'}
          error={!!errors?.accountBsb}
          errorMessage={errors?.accountBsb?.message}
          renderField={(error) => <TextField id={'accountBsb'} {...register('accountBsb')} error={error} />}
        />
        <FieldWrapper
          fieldId={'accountNumber'}
          label={'Account Number'}
          error={!!errors?.accountNumber}
          errorMessage={errors?.accountNumber?.message}
          renderField={(error) => <TextField id={'accountNumber'} {...register('accountNumber')} error={error} />}
        />
      </Stack>
    </Stack>
  );
};
