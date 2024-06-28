import { PageActions } from '@/components';
import { Box, Stack, Typography } from '@mui/material';

export const LiabilityForm = () => {
  return (
    <Stack height={'100%'}>
      <Box flex={1}>
        <Typography>Add Liability form *NO ASSET*</Typography>
      </Box>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => undefined,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => undefined,
        }}
      />
    </Stack>
  );
};
