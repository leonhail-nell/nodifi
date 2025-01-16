import Close from '@mui/icons-material/Close';
import { IconButton, Stack, Typography, TypographyProps } from '@mui/material';

export const BaseDialogHeader = ({
  title,
  titleProps = { variant: 'h6' },
  onClose,
}: {
  title?: string;
  titleProps?: TypographyProps;
  onClose: () => void;
}) => {
  return (
    <Stack direction={'row'} padding={3} alignItems={'center'} justifyContent={'space-between'}>
      <Typography {...titleProps}>{title}</Typography>
      <IconButton onClick={onClose} size={'small'}>
        <Close />
      </IconButton>
    </Stack>
  );
};
