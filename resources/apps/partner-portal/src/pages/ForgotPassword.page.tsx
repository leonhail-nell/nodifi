import { paths } from '@/routes';
import { Box, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ForgotPasswordForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useCallback } from 'react';

const ForgotPassword = () => {
  const { forgotPassword } = useAuth();
  const { mutate } = useMutation({
    mutationFn: ({ email }: { email: string }) => forgotPassword(email),
  });

  const handleSubmit = useCallback(
    (email: string) => {
      mutate({ email });
    },
    [mutate]
  );

  return (
    <Stack direction={'row'} height={'100%'}>
      <Box flexBasis={493} sx={{ backgroundColor: '#072221' }} />

      <Stack direction={'column'} justifyContent={'center'} alignItems={'center'} flex={1} paddingX={13}>
        <ForgotPasswordForm backToLoginPath={paths.home.path} onSubmit={handleSubmit} />
      </Stack>
    </Stack>
  );
};

export default ForgotPassword;
