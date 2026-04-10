import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Stack, TextField, Typography } from '@mui/material';
import { getServerError } from '@nodifi/utils';
import { isAxiosError } from 'axios';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { ENABLE_1PASSWORD_AUTOCOMPLETE } from '../../../constants';
import { resetPasswordFormSchema } from '../../../schemas';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthContainer } from './AuthContainer.component';
import { ResetPasswordFormRequirements } from './ResetPasswordFormRequirements.component';

type ResetPasswordFormProps = {
  backToLoginPath: string;
  email: string | null;
  onPasswordReset: (email: string, password: string, repeatPassword: string) => void;
  error?: boolean;
  failureReason?: unknown;
  brandLogo: string;
  isLoading?: boolean;
};

export const ResetPasswordForm = ({
  backToLoginPath,
  email,
  onPasswordReset,
  error,
  failureReason,
  brandLogo,
  isLoading,
}: ResetPasswordFormProps) => {
  const {
    register,
    handleSubmit,
    watch,
    formState: { errors },
  } = useForm({
    defaultValues: {
      email: email ?? '',
      password: '',
      repeatPassword: '',
    },
    mode: 'onBlur',
    resolver: zodResolver(resetPasswordFormSchema),
  });

  const handlePasswordReset = useCallback(
    ({ email, password, repeatPassword }: { email: string; password: string; repeatPassword: string }) => {
      onPasswordReset(email, password, repeatPassword);
    },
    [onPasswordReset]
  );

  const [password, repeatPassword] = watch(['password', 'repeatPassword']);

  const errorMessage = useMemo(
    () => (isAxiosError(failureReason) ? getServerError(failureReason) : 'Password reset failed. Please try again.'),
    [failureReason]
  );

  return (
    <AuthContainer backToLoginPath={backToLoginPath} brandLogo={brandLogo}>
      <Typography variant="h2">Set New Password</Typography>

      <Typography>Please enter a new password for your account.</Typography>

      <Stack component={'form'} onSubmit={handleSubmit(handlePasswordReset)} spacing={2}>
        <Stack>
          <FieldWrapper
            fieldId={'email'}
            label={'Email Address'}
            error={!!errors.email}
            errorMessage={errors.email?.message}
            renderField={(error, id) => (
              <TextField id={id} error={error} fullWidth {...register('email')} disabled type={'email'} />
            )}
          />

          <FieldWrapper
            fieldId={'newPassword'}
            label={'New Password'}
            error={!!errors.password}
            errorMessage={errors.password?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                error={error}
                fullWidth
                {...register('password')}
                type={'password'}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'repeatNewPassword'}
            label={'Repeat New Password'}
            error={!!errors.repeatPassword}
            errorMessage={errors.repeatPassword?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                error={error}
                fullWidth
                {...register('repeatPassword')}
                type={'password'}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
            )}
          />
        </Stack>

        <ResetPasswordFormRequirements password={password} repeatPassword={repeatPassword} />

        {error && <Alert severity={'error'}>{errorMessage}</Alert>}

        <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
          <Button variant={'contained'} color={'primary'} type={'submit'} loading={isLoading}>
            Reset Password
          </Button>
        </Stack>
      </Stack>
    </AuthContainer>
  );
};
