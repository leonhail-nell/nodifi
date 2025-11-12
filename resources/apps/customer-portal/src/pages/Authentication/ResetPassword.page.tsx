import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { PageTitleMeta, ResetPasswordForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate, useParams, useSearchParams } from 'react-router-dom';

const ResetPassword = () => {
  const { resetPassword } = useAuth();
  const theme = useTheme();
  const { token } = useParams();
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const email = searchParams.get('email');
  const { mutate, isError, isPending, failureReason } = useMutation({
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

          navigate(paths.applications.href());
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
        backToLoginPath={paths.login.href()}
        email={email}
        onPasswordReset={handlePasswordReset}
        isLoading={isPending}
        error={isError}
        failureReason={failureReason}
        brandLogo={theme.palette.branding.logos.large.dark}
      />
    </>
  );
};

export default ResetPassword;
