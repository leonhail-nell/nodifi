import { FieldWrapper, PrioritySelector } from '@/components';
import { CustomerPriorityOptions } from '@/constants';
import { Box, FormHelperText, Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { CustomerPrioritiesSchemaType } from './CustomerPriorities.schema';

export const CustomerPriorities = () => {
  const {
    register,
    setValue,
    formState: { errors },
  } = useFormContext<CustomerPrioritiesSchemaType>();

  register('customerPriorities.customerPriorities');

  return (
    <Stack spacing={3}>
      <Stack>
        <Typography variant="label">Prioritise the customers priorities</Typography>

        <Typography color={'text.secondary'}>
          Select an option to move it to the priorities list. Options can also be-ordered by drag and drop
        </Typography>
      </Stack>

      <Box>
        <PrioritySelector
          options={CustomerPriorityOptions}
          rootLabel="Options"
          containerLabel="Customer Priorities"
          onChange={(options) =>
            setValue('customerPriorities.customerPriorities', options?.map((option) => option.value) ?? [], {
              shouldDirty: true,
            })
          }
        />
        <FormHelperText error={!!errors.customerPriorities?.customerPriorities}>
          {errors.customerPriorities?.customerPriorities?.message}
        </FormHelperText>
      </Box>

      <FieldWrapper
        fieldId={'otherCustomerPriorities'}
        label="Other customer priorities"
        error={!!errors.customerPriorities?.otherCustomerPriorities}
        errorMessage={errors.customerPriorities?.otherCustomerPriorities?.message}
        renderField={(error) => (
          <TextField
            {...register('customerPriorities.otherCustomerPriorities')}
            multiline
            minRows={6}
            maxRows={6}
            error={error}
            id={'otherCustomerPriorities'}
          />
        )}
      />
    </Stack>
  );
};
