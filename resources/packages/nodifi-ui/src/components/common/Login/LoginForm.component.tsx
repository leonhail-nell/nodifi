import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, AlertTitle, Box, Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Link } from 'react-router';
import { ENABLE_1PASSWORD_AUTOCOMPLETE } from '../../../constants';
import { loginFormSchema } from '../../../schemas';
import { errorResponse } from '../../../types';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthContainer } from './AuthContainer.component';

type LoginFormProps = {
  onLogin: (email: string, password: string) => void;
  forgotPasswordPath: string;
  error?: errorResponse;
  brandLogo: string;
  isLoading?: boolean;
};

export const LoginForm = ({ onLogin, forgotPasswordPath, error, brandLogo, isLoading }: LoginFormProps) => {
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<{
    email: string;
    password: string;
  }>({
    defaultValues: {
      email: '',
      password: '',
    },
    resolver: zodResolver(loginFormSchema),
  });

  const onSubmit = useCallback(
    ({ email, password }: { email: string; password: string }) => {
      onLogin(email, password);
    },
    [onLogin]
  );

  return (
    <AuthContainer brandLogo={brandLogo}>
      <Typography variant="h2">Login</Typography>

      <Stack component={'form'} spacing={2} onSubmit={handleSubmit(onSubmit)}>
        <Box>
          <FieldWrapper
            fieldId={'email'}
            label={'Email Address'}
            error={!!errors.email}
            errorMessage={errors.email?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                {...register('email')}
                error={error}
                type={'email'}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'password'}
            label={'Password'}
            error={!!errors.password}
            errorMessage={errors.password?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                {...register('password')}
                error={error}
                type={'password'}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
            )}
          />
        </Box>

        {error?.isError && (
          <Alert severity={'error'}>
            <AlertTitle>Login failed.</AlertTitle>
            {error?.message && <Typography width={'100%'}>{error.message}</Typography>}
          </Alert>
        )}

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Link to={forgotPasswordPath}>
            <Typography color={'textSecondary'}>Forgot password?</Typography>
          </Link>

          <Button variant={'contained'} color={'primary'} type={'submit'} loading={isLoading}>
            Login
          </Button>
        </Stack>
      </Stack>
    </AuthContainer>
  );
};
