import { paths } from '@/routes';
import { useAuth } from '@nodifi/auth';
import { TwoFactorAuthenticationForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorAuthentication = () => {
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
        onSuccess: () => {
          navigate(paths.dashboard.href());
        },
      }
    );
  };

  return (
    <TwoFactorAuthenticationForm
      onVerify={handleVerifyCode}
      backToLoginPath={paths.home.path}
      recoveryCodePath={paths.twoFactorRecovery.href()}
      error={isError}
      brandLogo={`${import.meta.env.VITE_S3_URL}/img/lmg-asset-finance.svg`}
    />
  );
};

export default TwoFactorAuthentication;
