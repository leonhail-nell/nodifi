import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import { AuthContainer, PageTitleMeta, TwoFactorRecoveryCodesForm, TwoFactorSetupForm } from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';

const TwoFactorSetup = () => {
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
    <>
      <PageTitleMeta>
        <title>2fa Setup</title>
      </PageTitleMeta>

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
    </>
  );
};

export default TwoFactorSetup;
