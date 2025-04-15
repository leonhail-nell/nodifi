import { Stack, Typography } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';

export const PageTitleWithIcon = ({ icon, title }: { icon: typeof SvgIcon; title: string }) => {
  const Icon = icon;

  return (
    <Stack direction={'row'} spacing={2}>
      <Icon fontSize={'large'} color={'primary'} />
      <Typography variant={'h2'}>{title}</Typography>
    </Stack>
  );
};
