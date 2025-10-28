import { nodifiLogos } from '@/constants';
import { useAuth } from '@nodifi/auth';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { PageTitleMeta, TwoFactorRecoveryCodeForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorRecoveryCodePage = () => {
  const { twoFactorChallenge } = useAuth();
  const navigate = useNavigate();
  const { mutate, isError, isPending } = useMutation({
    mutationFn: (codes: { code?: string; recoveryCode?: string }) => twoFactorChallenge(codes),
  });

  const handleVerifyRecoveryCode = async (recoveryCode: string) => {
    mutate(
      {
        recoveryCode,
      },
      {
        onSuccess: () => navigate(paths.home.href()),
      }
    );
  };

  return (
    <>
      <PageTitleMeta>
        <title>2fa Recovery</title>
      </PageTitleMeta>

      <TwoFactorRecoveryCodeForm
        onVerify={handleVerifyRecoveryCode}
        backToLoginPath={paths.login.href()}
        appAuthenticationPath={paths.twoFactorAuthentication.href()}
        error={isError}
        brandLogo={nodifiLogos.large.dark}
        isLoading={isPending}
      />
    </>
  );
};

export default TwoFactorRecoveryCodePage;
