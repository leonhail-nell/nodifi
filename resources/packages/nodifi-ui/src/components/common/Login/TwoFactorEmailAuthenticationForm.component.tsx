import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Link } from 'react-router';
import { z } from 'zod';
import { ENABLE_1PASSWORD_AUTOCOMPLETE } from '../../../constants';
import { verifyCodeSchema } from '../../../schemas';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthContainer } from './AuthContainer.component';

type VerifyCodeSchemaType = z.infer<typeof verifyCodeSchema>;

type TwoFactorEmailAuthenticationFormProps = {
  onVerify: (code: string) => void;
  onResend: () => void;
  backToLoginPath: string;
  error: string;
  brandLogo: string;
  isLoading: boolean;
  isResending: boolean;
};

export const TwoFactorEmailAuthenticationForm = ({
  onVerify,
  onResend,
  backToLoginPath,
  error,
  brandLogo,
  isLoading,
  isResending,
}: TwoFactorEmailAuthenticationFormProps) => {
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<VerifyCodeSchemaType>({
    defaultValues: {
      code: '',
    },
    resolver: zodResolver(verifyCodeSchema),
  });

  const onSubmit = useCallback(() => {
    handleSubmit(
      ({ code }) => onVerify(code),
      (errors) => console.log('Form errors: ', errors)
    )();
  }, [handleSubmit, onVerify]);

  return (
    <AuthContainer backToLoginPath={backToLoginPath} brandLogo={brandLogo}>
      <Typography variant="h2">2-Factor Authentication</Typography>

      <Typography>Please enter the authentication code sent to your email address</Typography>

      <Stack component={'form'} onSubmit={handleSubmit(onSubmit)} spacing={2}>
        <FieldWrapper
          fieldId={'authenticationCode'}
          label={'Authentication Code'}
          error={!!errors.code}
          errorMessage={errors.code?.message}
          renderField={(error, id) => (
            <TextField
              id={id}
              {...register('code')}
              fullWidth
              error={error}
              slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
            />
          )}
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
    </AuthContainer>
  );
};
