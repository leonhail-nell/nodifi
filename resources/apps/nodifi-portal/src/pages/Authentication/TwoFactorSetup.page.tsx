import { nodifiLogos } from '@/constants';
import { useAuth } from '@nodifi/auth';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { AuthContainer, PageTitleMeta, TwoFactorRecoveryCodesForm, TwoFactorSetupForm } from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';

const TwoFactorSetupPage = () => {
  const { twoFactorGenerateQrCode, twoFactorVerifyCode } = useAuth();
  const { data } = useQuery({
    queryKey: ['2faQrCode'],
    queryFn: () => twoFactorGenerateQrCode(),
  });
  const { mutate, isError, isLoading, isSuccess } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
  });

  return (
    <>
      <PageTitleMeta>
        <title>2fa Setup</title>
      </PageTitleMeta>

      <AuthContainer backToLoginPath={paths.login.href()} brandLogo={nodifiLogos.large.dark}>
        {isSuccess ? (
          <TwoFactorRecoveryCodesForm recoveryCodes={data?.recoveryCodes} />
        ) : (
          <TwoFactorSetupForm
            onVerify={mutate}
            qrCode={data?.qrCode}
            qrSecret={data?.qrSecret}
            recoveryCodes={data?.recoveryCodes}
            isLoading={isLoading}
            error={isError}
            showRecoveryCodesStep={isSuccess}
          />
        )}
      </AuthContainer>
    </>
  );
};

export default TwoFactorSetupPage;
