import { Close } from '@mui/icons-material';
import { IconButton, Stack, Typography } from '@mui/material';

export const BaseDialogHeader = ({ title, onClose }: { title?: string; onClose: () => void }) => {
  return (
    <Stack direction={'row'} padding={3} alignItems={'center'} justifyContent={'space-between'}>
      <Typography variant={'h6'}>{title}</Typography>
      <IconButton onClick={onClose} size={'small'}>
        <Close />
      </IconButton>
    </Stack>
  );
};
