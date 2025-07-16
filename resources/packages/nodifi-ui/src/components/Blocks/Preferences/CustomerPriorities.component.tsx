import { Box, FormHelperText, Stack, TextField, Typography } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { CustomerPriorityOptions } from '../../../constants';
import { CustomerPrioritiesSchemaType } from '../../../schemas';
import { PrioritySelector } from '../../common/PrioritySelector/PrioritySelector.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

export const CustomerPriorities = () => {
  const {
    register,
    setValue,
    getValues,
    formState: { errors },
  } = useFormContext<{ customerPriorities: CustomerPrioritiesSchemaType }>();

  const root = useMemo(
    () =>
      CustomerPriorityOptions.filter(
        (option) => !getValues('customerPriorities.customerPriorities').includes(option.value)
      ),
    [getValues]
  );

  const container = useMemo(
    () =>
      CustomerPriorityOptions.filter((option) =>
        getValues('customerPriorities.customerPriorities').includes(option.value)
      ).sort(
        (a, b) =>
          getValues('customerPriorities.customerPriorities').indexOf(a.value) -
          getValues('customerPriorities.customerPriorities').indexOf(b.value)
      ),
    [getValues]
  );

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
          options={{
            root,
            container,
          }}
          rootLabel="Options"
          containerLabel="Customer Priorities"
          onChange={(options) =>
            setValue('customerPriorities.customerPriorities', options?.map((option) => option.value) ?? [], {
              shouldDirty: true,
            })
          }
        />
        <FormHelperText error={!!errors.customerPriorities}>{errors.customerPriorities?.message}</FormHelperText>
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
