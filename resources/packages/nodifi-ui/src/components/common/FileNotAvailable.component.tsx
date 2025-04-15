import ErrorOutlineOutlined from '@mui/icons-material/ErrorOutlineOutlined';
import { Stack, Typography } from '@mui/material';

export const FileNotAvailable = () => {
  return (
    <Stack height={'100%'}>
      <Stack spacing={2} alignItems={'center'} py={4} sx={(theme) => ({ background: theme.palette.grey['100'] })}>
        <ErrorOutlineOutlined fontSize={'large'} color={'error'} />
        <Typography>The file you have requested could not be found or is not yet available.</Typography>
      </Stack>
    </Stack>
  );
};
