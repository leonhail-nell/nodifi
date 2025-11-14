import { Stack, TextField, Typography } from '@mui/material';
import { EnablementDirectIntegrationsEnumsLenderSpecificForm } from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import { Controller, useFormContext } from 'react-hook-form';
import { NumberFormatBase, patternFormatter } from 'react-number-format';
import { FieldWrapper } from '../../../..';
import { useLenderSpecificForm } from '../../../../../hooks';
import { PepperConsumerSchemaType } from '../../../../../schemas';

export const DirectDebitSection = () => {
  const { register, control } = useFormContext<PepperConsumerSchemaType>();

  const { getValidation } = useLenderSpecificForm(EnablementDirectIntegrationsEnumsLenderSpecificForm.PepperConsumer);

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
          error={!!getValidation('Bank Account Name')}
          errorMessage={getValidation('Bank Account Name')}
          renderField={(error) => <TextField id={'accountName'} {...register('accountName')} error={error} />}
        />

        <FieldWrapper
          fieldId={'accountBsb'}
          label={'BSB'}
          error={!!getValidation('Bank Account BSB')}
          errorMessage={getValidation('Bank Account BSB')}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'accountBsb'}
              render={({ field: { ref, onChange, ...field } }) => (
                <NumberFormatBase
                  error={error}
                  id={id}
                  customInput={TextField}
                  format={(value) => patternFormatter(value, { format: '###-###' }).trim()}
                  inputRef={ref}
                  onChange={(e) => {
                    onChange?.(removeNonNumeric(e.target.value));
                  }}
                  {...field}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'accountNumber'}
          label={'Account Number'}
          error={!!getValidation('Bank Account Number')}
          errorMessage={getValidation('Bank Account Number')}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'accountNumber'}
              render={({ field: { ref, onChange, ...field } }) => (
                <NumberFormatBase
                  error={error}
                  id={id}
                  customInput={TextField}
                  format={(value) => patternFormatter(value, { format: '#########' }).trim()}
                  inputRef={ref}
                  onChange={(e) => {
                    onChange?.(removeNonNumeric(e.target.value));
                  }}
                  {...field}
                />
              )}
            />
          )}
        />
      </Stack>
    </Stack>
  );
};
