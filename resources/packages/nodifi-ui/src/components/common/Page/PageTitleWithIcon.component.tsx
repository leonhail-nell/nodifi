import { Stack, Typography } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { PageTitleMeta } from './PageTitleMeta.component';

export const PageTitleWithIcon = ({
  icon,
  title,
  description,
}: {
  icon: typeof SvgIcon;
  title: string;
  description?: string;
}) => {
  const Icon = icon;

  return (
    <>
      <PageTitleMeta>
        <title>{title}</title>
        <meta name="description" content={description} />
      </PageTitleMeta>
      <Stack direction={'row'} spacing={2}>
        <Icon fontSize={'large'} color={'primary'} />
        <Typography variant={'h2'}>{title}</Typography>
      </Stack>
    </>
  );
};
