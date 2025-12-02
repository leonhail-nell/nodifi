import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Link } from 'react-router-dom';
import { twoFactorSetupFormSchema } from '../../../schemas';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

type TwoFactorEmailSetupFormProps = {
  isLoading: boolean;
  onVerify: (code: string) => void;
  onResend: () => void;
  error: string;
  isResending: boolean;
};

export const TwoFactorEmailSetupForm = ({
  onVerify,
  onResend,
  error,
  isLoading,
  isResending,
}: TwoFactorEmailSetupFormProps) => {
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<{
    code: string;
  }>({
    defaultValues: {
      code: '',
    },
    resolver: zodResolver(twoFactorSetupFormSchema),
  });

  const onSubmit = useCallback(() => {
    handleSubmit(
      ({ code }) => onVerify(code),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, onVerify]);

  return (
    <Stack spacing={2}>
      <Typography variant="h2">Email 2-Factor Setup</Typography>

      <Typography color={'text.secondary'}>
        An second factor of authentication helps us keep your account more secure. The instructions below will allow you
        to get this setup.
      </Typography>

      <Typography>A verification code has been sent to your email address.</Typography>

      <Stack spacing={2} component={'form'} onSubmit={handleSubmit(onSubmit)}>
        <FieldWrapper
          fieldId={'verificationCode'}
          label={'Enter the verification code.'}
          error={!!errors.code}
          errorMessage={errors.code?.message}
          renderField={(error, id) => <TextField id={id} fullWidth {...register('code')} error={error} />}
        />

        {error && <Alert severity={'error'}>{error}</Alert>}

        <Typography color={'text.secondary'}>
          Email has not Arrived?{' '}
          <Typography component={'span'} color={isResending ? 'text.secondary' : 'primary'}>
            <Link to="#" onClick={() => !isResending && onResend()}>
              Resend Code
            </Link>
          </Typography>
        </Typography>

        <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
          <Button variant={'contained'} color={'primary'} type={'submit'} loading={isLoading}>
            Verify Code
          </Button>
        </Stack>
      </Stack>
    </Stack>
  );
};
