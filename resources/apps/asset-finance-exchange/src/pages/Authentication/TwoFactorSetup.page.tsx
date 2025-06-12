import { paths } from '@/routes/paths';
import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { TwoFactorSetupForm } from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';

const TwoFactorSetupPage = () => {
  const { twoFactorGenerateQrCode, twoFactorVerifyCode } = useAuth();
  const theme = useTheme();
  const { data } = useQuery({
    queryKey: ['2faQrCode'],
    queryFn: () => twoFactorGenerateQrCode(),
  });
  const { mutate, isError, isLoading, isSuccess } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
  });

  return (
    <TwoFactorSetupForm
      onVerify={mutate}
      qrCode={data?.qrCode}
      qrSecret={data?.qrSecret}
      recoveryCodes={data?.recoveryCodes}
      backToLoginPath={paths.login.href()}
      isLoading={isLoading}
      error={isError}
      showRecoveryCodesStep={isSuccess}
      brandLogo={theme.palette.branding.logos.large.dark}
    />
  );
};

export default TwoFactorSetupPage;
