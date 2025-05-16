import { paths } from '@/routes';
import { Box, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { TwoFactorAuthenticationForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorAuthentication = () => {
  const { twoFactorChallenge } = useAuth();
  const navigate = useNavigate();
  const { mutateAsync, isError } = useMutation({
    mutationFn: (codes: { code?: string; recoveryCode?: string }) => twoFactorChallenge(codes),
  });

  const handleVerifyCode = async (code: string) => {
    const res = await mutateAsync({
      code,
    });

    if (typeof res === 'object') {
      navigate(paths.dashboard.href());
    }
  };

  return (
    <Stack direction={'row'} height={'100%'}>
      <Box flexBasis={493} sx={{ backgroundColor: '#072221' }} />

      <Stack direction={'column'} justifyContent={'center'} alignItems={'center'} flex={1} paddingX={13}>
        <TwoFactorAuthenticationForm
          onVerify={handleVerifyCode}
          backToLoginPath={paths.home.path}
          recoveryCodePath={paths.twoFactorRecovery.href()}
          error={isError}
        />
      </Stack>
    </Stack>
  );
};

export default TwoFactorAuthentication;
