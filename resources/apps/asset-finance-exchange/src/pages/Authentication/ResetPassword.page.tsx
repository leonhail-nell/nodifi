import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { PageTitleMeta, ResetPasswordForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate, useParams, useSearchParams } from 'react-router-dom';

const ResetPasswordPage = () => {
  const { resetPassword } = useAuth();
  const { token } = useParams();
  const theme = useTheme();
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const email = searchParams.get('email');

  const { mutate, isError, isLoading, failureReason } = useMutation({
    mutationFn: ({
      email,
      password,
      repeatPassword,
      token,
    }: {
      email: string;
      password: string;
      repeatPassword: string;
      token: string;
    }) => resetPassword(email, password, repeatPassword, token),
  });

  const handlePasswordReset = async (email: string, password: string, repeatPassword: string) => {
    if (!token) {
      throw Error('Token is required');
    }

    mutate(
      {
        email,
        password,
        repeatPassword,
        token,
      },
      {
        onSuccess: (res) => {
          if (res.twoFactor) {
            return navigate(paths.twoFactorAuthentication.href());
          }

          if (res.twoFactorSetup) {
            return navigate(paths.twoFactorSetup.href());
          }

          navigate(paths.home.href());
        },
      }
    );
  };

  return (
    <>
      <PageTitleMeta>
        <title>Reset Password</title>
      </PageTitleMeta>

      <ResetPasswordForm
        backToLoginPath={paths.home.href()}
        brandLogo={theme.palette.branding.logos.large.dark}
        email={email}
        failureReason={failureReason}
        onPasswordReset={handlePasswordReset}
        error={isError}
        isLoading={isLoading}
      />
    </>
  );
};

export default ResetPasswordPage;
