import { Box, Stack } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';

export const GlassGuidePlaceholder = ({ ...rest }: ComponentPropsWithoutRef<typeof Stack>) => {
  return (
    <Stack display={'flex'} direction={'column'} justifyContent={'space-between'} {...rest}>
      <Box
        marginBottom={2}
        borderRadius={2}
        bgcolor={'lightGray'}
        overflow={'hidden'}
        minHeight={320}
        sx={{ display: { xs: 'none', sm: 'block' } }}
      />
      <Stack display={'flex'} flexDirection={'row-reverse'}>
        <Box bgcolor={'lightGray'} height={55} flexBasis={250} borderRadius={2} marginBottom={2} />
      </Stack>
      <Box bgcolor={'lightGray'} minHeight={300} borderRadius={2} />
    </Stack>
  );
};
