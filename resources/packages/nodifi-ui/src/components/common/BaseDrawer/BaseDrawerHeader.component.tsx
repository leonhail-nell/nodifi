import Close from '@mui/icons-material/Close';
import { IconButton, Stack, Typography } from '@mui/material';

export const BaseDrawerHeader = ({ title, onClose }: { title?: string; onClose: () => void }) => {
  return (
    <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} padding={{ xs: 2, sm: 3 }}>
      <Typography variant={'h3'}>{title}</Typography>
      <IconButton onClick={onClose} size={'small'}>
        <Close />
      </IconButton>
    </Stack>
  );
};
