import { nodifiLogos } from '@/constants';
import { paths } from '@/routes/paths';
import { useAuth } from '@nodifi/auth';
import { TwoFactorRecoveryCodeForm } from '@nodifi/ui';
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
    <TwoFactorRecoveryCodeForm
      onVerify={handleVerifyRecoveryCode}
      backToLoginPath={paths.login.href()}
      appAuthenticationPath={paths.twoFactorAuthentication.href()}
      error={isError}
      brandLogo={nodifiLogos.large.dark}
      isLoading={isPending}
    />
  );
};

export default TwoFactorRecoveryCodePage;
