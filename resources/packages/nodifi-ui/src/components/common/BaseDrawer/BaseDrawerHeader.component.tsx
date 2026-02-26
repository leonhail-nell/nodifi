import Close from '@mui/icons-material/Close';
import { IconButton, Stack, Typography } from '@mui/material';
import { ReactNode } from 'react';

export const BaseDrawerHeader = ({
  title,
  image,
  onClose,
}: {
  title?: string;
  image?: ReactNode;
  onClose: () => void;
}) => {
  return (
    <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} padding={{ xs: 2, sm: 3 }}>
      <Stack direction={'row'} alignItems={'center'} gap={1}>
        {image && image}
        {title && <Typography variant={'h3'}>{title}</Typography>}
      </Stack>
      <IconButton onClick={onClose} size={'small'}>
        <Close />
      </IconButton>
    </Stack>
  );
};
