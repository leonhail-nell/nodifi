import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { TwoFactorRecoveryCodeForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorRecoveryCodePage = () => {
  const { twoFactorChallenge } = useAuth();
  const navigate = useNavigate();
  const theme = useTheme();
  const { mutateAsync, isError, isLoading } = useMutation({
    mutationFn: (codes: { code?: string; recoveryCode?: string }) => twoFactorChallenge(codes),
  });

  const handleVerifyRecoveryCode = async (recoveryCode: string) => {
    const response = await mutateAsync({
      recoveryCode,
    });

    if (typeof response === 'object') {
      navigate(paths.home.href());
    }
  };

  return (
    <TwoFactorRecoveryCodeForm
      onVerify={handleVerifyRecoveryCode}
      backToLoginPath={paths.login.href()}
      appAuthenticationPath={paths.twoFactorAuthentication.href()}
      error={isError}
      brandLogo={theme.palette.branding.logos.large.dark}
      isLoading={isLoading}
    />
  );
};

export default TwoFactorRecoveryCodePage;
