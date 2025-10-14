import { Divider, Stack, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { FieldWrapper, TextEditorField } from '../../../../../components';
import { PepperConsumerSchemaType } from '../../../../../schemas/LenderSpecificData.schema';

export const LenderNotesSection = () => {
  const {
    control,
    formState: { errors },
  } = useFormContext<PepperConsumerSchemaType>();

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
      <Stack spacing={2} maxWidth={230} width={'100%'}>
        <Typography variant="h3">Lender Notes</Typography>
        <Typography color="text.secondary">Notes will be saved on this submission and the loan details.</Typography>
      </Stack>
      <Stack flexGrow={1} spacing={2} divider={<Divider />}>
        <FieldWrapper
          fieldId={'lenderNotes'}
          error={!!errors.lenderNotes}
          errorMessage={errors.lenderNotes?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'lenderNotes'}
              render={({ field: { onChange, ref, ...field } }) => (
                <TextEditorField
                  {...field}
                  ref={ref}
                  error={error}
                  editable={true}
                  onChange={onChange}
                  height={'100%'}
                  sx={(theme) => ({
                    minHeight: theme.spacing(30),
                  })}
                />
              )}
            />
          )}
        />
      </Stack>
    </Stack>
  );
};
