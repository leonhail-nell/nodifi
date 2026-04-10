import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Stack, TextField, Typography } from '@mui/material';
import { FormEvent, useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Link } from 'react-router';
import { z } from 'zod';
import { ENABLE_1PASSWORD_AUTOCOMPLETE } from '../../../constants';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthContainer } from './AuthContainer.component';

const forgotPasswordFormSchema = z.object({
  email: z.string().email('Invalid email address'),
});

type ForgotPasswordFormProps = {
  backToLoginPath: string;
  onSubmit: (email: string) => void;
  error?: boolean;
  showSent?: boolean;
  brandLogo: string;
  isLoading?: boolean;
};

export const ForgotPasswordForm = ({
  backToLoginPath,
  onSubmit,
  error,
  showSent,
  brandLogo,
  isLoading,
}: ForgotPasswordFormProps) => {
  const {
    register,
    handleSubmit,
    watch,
    formState: { errors },
  } = useForm<{
    email: string;
  }>({
    defaultValues: {
      email: '',
    },
    resolver: zodResolver(forgotPasswordFormSchema),
  });

  const email = watch('email');

  const onSubmitForm = useCallback(
    (e: FormEvent<HTMLFormElement>) => {
      e.preventDefault();

      handleSubmit(
        ({ email }) => {
          onSubmit(email);
        },
        (errors) => console.error('Form errors:', errors)
      )();
    },
    [handleSubmit, onSubmit]
  );

  if (showSent) {
    return (
      <AuthContainer brandLogo={brandLogo}>
        <Typography variant="h2">Password Reset Sent</Typography>

        <Typography>
          {`If an account exists for ${email} a password reset email will be sent with instructions to reset your
          password.`}
        </Typography>

        <Typography>Password reset links are valid for 48 hours.</Typography>

        <Link to={backToLoginPath}>
          <Button variant={'contained'} color={'primary'}>
            Back To Login
          </Button>
        </Link>
      </AuthContainer>
    );
  }

  return (
    <AuthContainer backToLoginPath={backToLoginPath} brandLogo={brandLogo}>
      <Typography variant="h2">Forgot Password?</Typography>

      <Typography>
        If you have forgotten your password you can enter your email address below to receive an email with instructions
        to reset your password.
      </Typography>

      <Stack component={'form'} onSubmit={onSubmitForm} spacing={2}>
        <FieldWrapper
          fieldId={'email'}
          label={'Email Address'}
          error={!!errors.email}
          errorMessage={errors.email?.message}
          renderField={(error, id) => (
            <TextField
              id={id}
              fullWidth
              {...register('email')}
              error={error}
              type={'email'}
              slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
            />
          )}
        />

        {error && <Alert severity={'error'}>Invalid email, please try again.</Alert>}

        <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
          <Button variant={'contained'} color={'primary'} type={'submit'} loading={isLoading}>
            Next
          </Button>
        </Stack>
      </Stack>
    </AuthContainer>
  );
};
