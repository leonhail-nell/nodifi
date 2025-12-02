import { nodifiLogos } from '@/constants';
import { useAuth } from '@nodifi/auth';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { AuthContainer, PageTitleMeta, TwoFactorSetupForm } from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorSetupPage = () => {
  const navigate = useNavigate();
  const { twoFactorGenerateQrCode, twoFactorVerifyCode } = useAuth();
  const { data } = useQuery({
    queryKey: ['2faQrCode'],
    queryFn: () => twoFactorGenerateQrCode(),
  });

  const { mutate, isError, isPending } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
    onSuccess: () => {
      navigate(paths.twoFactorConfirmRecoveryCodes.href(), { state: { recoveryCodes: data?.recoveryCodes } });
    },
  });

  return (
    <>
      <PageTitleMeta>
        <title>2fa Setup</title>
      </PageTitleMeta>

      <AuthContainer backToLoginPath={paths.login.href()} brandLogo={nodifiLogos.large.dark}>
        <TwoFactorSetupForm
          onVerify={mutate}
          qrCode={data?.qrCode}
          qrSecret={data?.qrSecret}
          isLoading={isPending}
          error={isError}
        />
      </AuthContainer>
    </>
  );
};

export default TwoFactorSetupPage;
