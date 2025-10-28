import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { PageTitleMeta, TwoFactorAuthenticationForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorAuthentication = () => {
  const { twoFactorChallenge } = useAuth();
  const theme = useTheme();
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
          navigate(paths.applications.href());
        },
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
        brandLogo={theme.palette.branding.logos.large.dark}
      />
    </>
  );
};

export default TwoFactorAuthentication;
