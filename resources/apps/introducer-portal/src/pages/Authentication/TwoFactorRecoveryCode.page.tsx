import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import { PageTitleMeta, TwoFactorRecoveryCodeForm } from '@nodifi/ui';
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
            navigate(paths.dashboard.href());
          },
        }
      );
    },
    [mutate, navigate]
  );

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
        brandLogo={theme.palette.branding.logos.large.dark}
      />
    </>
  );
};

export default TwoFactorRecoveryCode;
