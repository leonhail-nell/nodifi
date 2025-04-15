import { zodResolver } from '@hookform/resolvers/zod';
import Info from '@mui/icons-material/Info';
import { Alert, AlertTitle, Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link } from 'react-router-dom';
import { LoginFormSchemaType, loginFormSchema } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const LoginForm = ({
  onLogin,
  isError = false,
}: {
  onLogin: (data: LoginFormSchemaType) => void;
  isError?: boolean;
}) => {
  const methods = useForm<LoginFormSchemaType>({
    resolver: zodResolver(loginFormSchema),
    defaultValues: {
      email: undefined,
      password: undefined,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    register,
    formState: { errors },
  } = methods;

  const handleLogin = useCallback(() => {
    handleSubmit(onLogin, (errors) => console.warn('Form errors: ', errors))();
  }, [handleSubmit, onLogin]);

  return (
    <Stack spacing={2}>
      <FormProvider {...methods}>
        <FieldWrapper
          fieldId={'email'}
          label={'Email Address'}
          error={!!errors.email}
          errorMessage={errors.email?.message}
          renderField={(error) => <TextField {...register('email')} error={error} />}
        />
        <FieldWrapper
          fieldId={'password'}
          label={'Password'}
          error={!!errors.password}
          errorMessage={errors.password?.message}
          renderField={(error) => <TextField {...register('password')} error={error} type={'password'} />}
        />
      </FormProvider>

      {isError && (
        <Alert icon={<Info fontSize={'small'} />} severity={'error'} sx={{ width: '100%' }}>
          <AlertTitle>Login failed. The email address and password entered are not valid.</AlertTitle>
        </Alert>
      )}

      <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
        <Link to={'/afx/forgot-password'} style={{ textDecoration: 'none' }}>
          <Typography
            color={'text.secondary'}
            sx={(theme) => ({
              ':hover': {
                color: theme.palette.primary.main,
                cursor: 'pointer',
                textDecoration: 'underline',
              },
            })}
          >
            Forgot password?
          </Typography>
        </Link>

        <Button variant={'contained'} color={'primary'} onClick={handleLogin}>
          Login
        </Button>
      </Stack>
    </Stack>
  );
};
