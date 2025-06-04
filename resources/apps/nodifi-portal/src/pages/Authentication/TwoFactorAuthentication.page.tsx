import { nodifiLogos } from '@/constants';
import { paths } from '@/routes/paths';
import { useAuth } from '@nodifi/auth';
import { TwoFactorAuthenticationForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorAuthenticationPage = () => {
  const { twoFactorChallenge } = useAuth();
  const navigate = useNavigate();
  const { mutateAsync, isError, isLoading } = useMutation({
    mutationFn: (codes: { code?: string; recoveryCode?: string }) => twoFactorChallenge(codes),
  });

  const handleVerifyCode = async (code: string) => {
    const response = await mutateAsync({
      code,
    });

    if (typeof response === 'object') {
      navigate(paths.home.href());
    }
  };

  return (
    <>
      <TwoFactorAuthenticationForm
        onVerify={handleVerifyCode}
        backToLoginPath={paths.login.href()}
        recoveryCodePath={paths.twoFactorRecovery.href()}
        error={isError}
        brandLogo={nodifiLogos.large.dark}
        isLoading={isLoading}
      />
    </>
  );
};

export default TwoFactorAuthenticationPage;
