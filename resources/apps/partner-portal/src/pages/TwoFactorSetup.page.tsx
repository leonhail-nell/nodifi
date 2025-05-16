import { paths } from '@/routes';
import { Box, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { TwoFactorSetupForm } from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';

const TwoFactorSetup = () => {
  const { twoFactorGenerateQrCode, twoFactorVerifyCode } = useAuth();
  const { data } = useQuery({
    queryKey: ['2faQrCode'],
    queryFn: () => twoFactorGenerateQrCode(),
  });
  const { mutate, isError, isLoading, isSuccess } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
  });

  return (
    <Stack direction={'row'} height={'100%'}>
      <Box flexBasis={493} sx={{ backgroundColor: '#072221' }} />

      <Stack direction={'column'} justifyContent={'center'} alignItems={'center'} flex={1} paddingX={13}>
        <TwoFactorSetupForm
          onVerify={mutate}
          qrCode={data?.qrCode}
          recoveryCodes={data?.recoveryCodes}
          backToLoginPath={paths.home.path}
          isLoading={isLoading}
          error={isError}
          showRecoveryCodesStep={isSuccess}
        />
      </Stack>
    </Stack>
  );
};

export default TwoFactorSetup;
