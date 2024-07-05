import { SvgIconComponent } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';

export const PageTitleWithIcon = ({ icon, title }: { icon: SvgIconComponent; title: string }) => {
  const Icon = icon;

  return (
    <Stack direction={'row'} spacing={2}>
      <Icon fontSize={'large'} color={'primary'} />
      <Typography variant={'h2'}>{title}</Typography>
    </Stack>
  );
};
