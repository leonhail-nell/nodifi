import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { LoginForm, PageTitleMeta, ValidationErrorResponse } from '@nodifi/ui';
import { isValidationError } from '@nodifi/utils';
import { useMutation } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';

const Login = () => {
  const { login } = useAuth();
  const navigate = useNavigate();
  const theme = useTheme();
  const { mutate, error, isError, isPending } = useMutation({
    mutationFn: ({ email, password, rememberMe }: { email: string; password: string; rememberMe: boolean }) =>
      login(email, password, rememberMe),
  });

  const handleLogin = async (email: string, password: string) => {
    mutate(
      {
        email,
        password,
        rememberMe: false,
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

  const message = useMemo(() => {
    if (isValidationError<ValidationErrorResponse>(error)) {
      return error.response?.data.message;
    }
  }, [error]);

  return (
    <>
      <PageTitleMeta>
        <title>Login</title>
      </PageTitleMeta>

      <LoginForm
        onLogin={handleLogin}
        forgotPasswordPath={paths.forgotPassword.href()}
        error={{ isError, message }}
        brandLogo={theme.palette.branding.logos.large.dark}
        isLoading={isPending}
      />
    </>
  );
};

export default Login;
