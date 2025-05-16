import { paths } from '@/routes';
import { Box, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { LoginForm } from '@nodifi/ui';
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
        onSuccess: (res) => {
          if (res.twoFactor) {
            return navigate(paths.twoFactorAuthentication.href());
          }

          if (res.twoFactorSetup) {
            return navigate(paths.twoFactorSetup.href());
          }

          navigate(paths.dashboard.href());
        },
      }
    );
  };

  return (
    <Stack direction={'row'} height={'100%'}>
      <Box flexBasis={493} sx={{ backgroundColor: '#072221' }} />

      <Stack direction={'column'} justifyContent={'center'} alignItems={'center'} flex={1} paddingX={13}>
        <LoginForm
          onLogin={handleLogin}
          forgotPasswordPath={paths.forgotPassword.href()}
          error={'need to pass error message from response'}
        />
      </Stack>
    </Stack>
  );
};

export default Login;
