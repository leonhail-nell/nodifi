import { paths } from '@/routes';
import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { TwoFactorRecoveryCodeForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';

const TwoFactorRecoveryCode = () => {
  const { twoFactorChallenge } = useAuth();
  const theme = useTheme();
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
            navigate(paths.applications.href());
          },
        }
      );
    },
    [mutate, navigate]
  );

  return (
    <TwoFactorRecoveryCodeForm
      onVerify={handleVerifyRecoveryCode}
      backToLoginPath={paths.login.href()}
      appAuthenticationPath={paths.twoFactorAuthentication.href()}
      error={isError}
      brandLogo={theme.palette.branding.logos.large.dark}
    />
  );
};

export default TwoFactorRecoveryCode;
