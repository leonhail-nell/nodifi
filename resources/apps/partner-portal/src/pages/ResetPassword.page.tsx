import { paths } from '@/routes';
import { Box, Stack } from '@mui/material';
import { ResetPasswordForm } from '@nodifi/ui';

const ResetPassword = () => {
  return (
    <Stack direction={'row'} height={'100%'}>
      <Box flexBasis={493} sx={{ backgroundColor: '#072221' }} />

      <Stack direction={'column'} justifyContent={'center'} alignItems={'center'} flex={1} paddingX={13}>
        <ResetPasswordForm backToLoginPath={paths.home.path} />
      </Stack>
    </Stack>
  );
};

export default ResetPassword;
