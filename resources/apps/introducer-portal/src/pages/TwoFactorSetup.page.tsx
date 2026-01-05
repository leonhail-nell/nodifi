import { useAuth } from '@nodifi/auth';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import { NavigationBack, PageContainer, PageHeader, TwoFactorRecoveryCodesForm, TwoFactorSetupForm } from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';

const TwoFactorSetup = () => {
  const { twoFactorGenerateQrCode, twoFactorVerifyCode } = useAuth();
  const { data } = useQuery({
    queryKey: ['2faQrCode'],
    queryFn: () => twoFactorGenerateQrCode(),
  });
  const { mutate, isError, isPending, isSuccess } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
  });

  return (
    <PageContainer disableGutters={false} size={'sm'} sx={{ paddingTop: 4 }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.accountSettings.href()} />
      </PageHeader>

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
    </PageContainer>
  );
};

export default TwoFactorSetup;
