import { Box, Stack, Typography } from '@mui/material';
import { Overlay } from './Overlay.component';

export const OptionsOverlay = ({ isOpen, onClose }: { isOpen: boolean; onClose: () => void }) => {
  return (
    <Overlay isOpen={isOpen} onClose={onClose}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems="center" paddingX={2} marginBottom={2}>
        <Typography variant="h6">Options</Typography>
      </Stack>

      <Stack paddingX={2} spacing={1}>
        <Typography variant={'body2'}>Default state</Typography>

        <Typography>Set the default state for the asset finance knowledge and Nodifi Insights panel.</Typography>

        <Stack spacing={1}>
          <Box padding={2} sx={{ border: '1px solid black' }}>
            Option 1
          </Box>
          <Box padding={2} sx={{ border: '1px solid black' }}>
            Option 2
          </Box>
          <Box padding={2} sx={{ border: '1px solid black' }}>
            Option 3
          </Box>
        </Stack>
      </Stack>
    </Overlay>
  );
};
