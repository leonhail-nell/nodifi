import { nodifiLogos } from '@/constants';
import { paths } from '@/routes/paths';
import { navigateToRedirectOrFallback, useAuth } from '@nodifi/auth';
import { PageTitleMeta, TwoFactorAuthenticationForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorAuthenticationPage = () => {
  const { twoFactorChallenge } = useAuth();
  const navigate = useNavigate();
  const { mutate, isError } = useMutation({
    mutationFn: (codes: { code?: string; recoveryCode?: string }) => twoFactorChallenge(codes),
  });

  const handleVerifyCode = async (code: string) => {
    mutate(
      {
        code,
      },
      {
        onSuccess: () => navigateToRedirectOrFallback(navigate, paths.home.href()),
      }
    );
  };

  return (
    <>
      <PageTitleMeta>
        <title>2fa Code</title>
      </PageTitleMeta>

      <TwoFactorAuthenticationForm
        onVerify={handleVerifyCode}
        backToLoginPath={paths.login.href()}
        recoveryCodePath={paths.twoFactorRecovery.href()}
        error={isError}
        brandLogo={nodifiLogos.large.dark}
      />
    </>
  );
};

export default TwoFactorAuthenticationPage;
