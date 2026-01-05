import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { AuthContainer, TwoFactorRecoveryCodesForm, TwoFactorSetupForm } from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';

const TwoFactorSetupPage = () => {
  const { twoFactorGenerateQrCode, twoFactorVerifyCode } = useAuth();
  const theme = useTheme();
  const { data } = useQuery({
    queryKey: ['2faQrCode'],
    queryFn: () => twoFactorGenerateQrCode(),
  });
  const { mutate, isError, isPending, isSuccess } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
  });

  return (
    <AuthContainer backToLoginPath={paths.login.href()} brandLogo={theme.palette.branding.logos.large.dark}>
      {isSuccess ? (
        <TwoFactorRecoveryCodesForm recoveryCodes={data?.recoveryCodes} />
      ) : (
        <TwoFactorSetupForm
          onVerify={mutate}
          qrCode={data?.qrCode}
          qrSecret={data?.qrSecret}
          recoveryCodes={data?.recoveryCodes}
          isLoading={isPending}
          error={isError}
          showRecoveryCodesStep={isSuccess}
        />
      )}
    </AuthContainer>
  );
};

export default TwoFactorSetupPage;
