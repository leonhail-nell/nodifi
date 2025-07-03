import { Box, Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { BidSecondaryPreferenceSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const ApplicationQuoteBidSecondaryPreferenceForm = () => {
  const {
    formState: { errors },
    register,
  } = useFormContext<BidSecondaryPreferenceSchemaType>();

  return (
    <Stack spacing={2}>
      <Box>
        <Typography marginBottom={1} variant="h5">
          Alternative Lender Recommendation
        </Typography>
        <Typography>Please provide the rationale for why this is the secondary recommendation.</Typography>
      </Box>

      <FieldWrapper
        fieldId={'recommendationReason'}
        label="Why is this the secondary option?"
        error={!!errors.recommendationReason}
        errorMessage={errors.recommendationReason?.message}
        renderField={(error) => (
          <TextField
            multiline
            rows={3}
            {...register(`recommendationReason`)}
            sx={{ backgroundColor: 'background.paper' }}
            error={error}
            slotProps={{
              htmlInput: {
                maxLength: -1,
              },
            }}
          />
        )}
      />
    </Stack>
  );
};
