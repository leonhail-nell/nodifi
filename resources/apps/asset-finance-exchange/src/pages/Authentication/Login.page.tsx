import { paths } from '@/routes/paths';
import { Box, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { LoginForm, PageTitleMeta } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const Login = () => {
  const { login } = useAuth();
  const navigate = useNavigate();
  const { mutate } = useMutation({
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

          navigate(paths.dashboard.href());
        },
      }
    );
  };

  return (
    <>
      <PageTitleMeta>
        <title>Login</title>
      </PageTitleMeta>

      <Stack direction={'row'} height={'100%'}>
        <Box flexBasis={493} sx={{ backgroundColor: '#072221' }} />

        <Stack direction={'column'} justifyContent={'center'} alignItems={'center'} flex={1} paddingX={13}>
          <LoginForm
            onLogin={handleLogin}
            forgotPasswordPath={paths.forgotPassword.href()}
            error={'Error Login Response'}
            brandLogo={`${import.meta.env.VITE_S3_URL}/img/lmg-asset-finance.svg`}
          />
        </Stack>
      </Stack>
    </>
  );
};

export default Login;
