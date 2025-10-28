import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { LoginForm, PageTitleMeta, ValidationErrorResponse } from '@nodifi/ui';
import { isValidationError } from '@nodifi/utils';
import { useMutation } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

const LoginPage = () => {
  const { login } = useAuth();
  const navigate = useNavigate();
  const theme = useTheme();
  const { mutate, error, isError, isLoading } = useMutation({
    mutationFn: ({ email, password }: { email: string; password: string }) => login(email, password),
  });

  const handleLogin = async (email: string, password: string) => {
    mutate(
      {
        email,
        password,
      },
      {
        onSuccess: (response) => {
          if (response.twoFactor) {
            return navigate(paths.twoFactorAuthentication.href());
          }

          if (response.twoFactorSetup) {
            return navigate(paths.twoFactorSetup.href());
          }

          navigate(paths.home.href());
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
        isLoading={isLoading}
      />
    </>
  );
};

export default LoginPage;
