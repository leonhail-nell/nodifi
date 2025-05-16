import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, AlertTitle, Box, Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Link } from 'react-router-dom';
import { z } from 'zod';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthLayout } from './AuthLayout.component';

const loginFormSchema = z.object({
  email: z.string().email('Invalid email address'),
  password: z.string().min(1, 'Password is required'),
});

type LoginFormProps = {
  onLogin: (email: string, password: string) => void;
  forgotPasswordPath: string;
  error?: string;
};

export const LoginForm = ({ onLogin, forgotPasswordPath, error }: LoginFormProps) => {
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<{
    email: string;
    password: string;
  }>({
    defaultValues: {
      email: 'afxdev@nodifi.com.au',
      password: 'password',
    },
    resolver: zodResolver(loginFormSchema),
  });

  const onSubmit = useCallback(() => {
    handleSubmit(
      ({ email, password }) => {
        onLogin(email, password);
      },
      (errors) => {
        console.error('Form errors: ', errors);
      }
    )();
  }, [handleSubmit, onLogin]);

  return (
    <AuthLayout>
      <Typography variant="h2">Login</Typography>

      <Stack component={'form'} spacing={2} onSubmit={handleSubmit(onSubmit)}>
        <Box>
          <FieldWrapper
            fieldId={'email'}
            label={'Email Address'}
            error={!!errors.email}
            errorMessage={errors.email?.message}
            renderField={(error, id) => <TextField id={id} {...register('email')} error={error} />}
          />

          <FieldWrapper
            fieldId={'password'}
            label={'Password'}
            error={!!errors.password}
            errorMessage={errors.password?.message}
            renderField={(error, id) => <TextField id={id} {...register('password')} error={error} type={'password'} />}
          />
        </Box>

        {error && (
          <Alert severity={'error'}>
            <AlertTitle>Login failed</AlertTitle>
            <Typography width={'100%'}>{error}</Typography>
          </Alert>
        )}

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Link to={forgotPasswordPath}>
            <Typography>Forgot password?</Typography>
          </Link>

          <Button variant={'contained'} color={'primary'} type={'submit'}>
            Login
          </Button>
        </Stack>
      </Stack>
    </AuthLayout>
  );
};
