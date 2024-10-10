import { FieldWrapper } from '@/components';
import { CpddPreferenceSchemaType } from '@/schemas';
import { Box, Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const ApplicationQuoteCpddPreferenceForm = () => {
  const {
    formState: { errors },
    register,
  } = useFormContext<CpddPreferenceSchemaType>();

  return (
    <Stack spacing={2}>
      <Box>
        <Typography>Please provide the rationale for why this is the recommendation.</Typography>
      </Box>

      <FieldWrapper
        fieldId={'recommendationReason'}
        label="Recommendation Reason"
        error={!!errors.recommendationReason}
        errorMessage={errors.recommendationReason?.message}
        renderField={(error) => <TextField multiline rows={3} {...register(`recommendationReason`)} error={error} />}
      />
    </Stack>
  );
};
