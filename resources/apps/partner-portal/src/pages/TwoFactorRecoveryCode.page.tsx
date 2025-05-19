import { paths } from '@/routes';
import { useAuth } from '@nodifi/auth';
import { TwoFactorRecoveryCodeForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';

const TwoFactorRecoveryCode = () => {
  const { twoFactorChallenge } = useAuth();
  const navigate = useNavigate();
  const { mutate, isError } = useMutation({
    mutationFn: (codes: { code?: string; recoveryCode?: string }) => twoFactorChallenge(codes),
  });

  const handleVerifyRecoveryCode = useCallback(
    (recoveryCode: string) => {
      mutate(
        {
          recoveryCode,
        },
        {
          onSuccess: () => {
            navigate(paths.dashboard.href());
          },
        }
      );
    },
    [mutate, navigate]
  );

  return (
    <TwoFactorRecoveryCodeForm
      onVerify={handleVerifyRecoveryCode}
      backToLoginPath={paths.home.path}
      appAuthenticationPath={paths.twoFactorAuthentication.href()}
      error={isError}
      brandLogo={`${import.meta.env.VITE_S3_URL}/img/lmg-asset-finance.svg`}
    />
  );
};

export default TwoFactorRecoveryCode;
