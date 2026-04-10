import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Link } from 'react-router';
import { z } from 'zod';
import { ENABLE_1PASSWORD_AUTOCOMPLETE } from '../../../constants';
import { twoFactorRecoveryCodeFormSchema } from '../../../schemas';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthContainer } from './AuthContainer.component';

type TwoFactorRecoveryCodeFormSchemaType = z.infer<typeof twoFactorRecoveryCodeFormSchema>;

type TwoFactorRecoveryCodeFormProps = {
  onVerify: (recoveryCode: string) => void;
  backToLoginPath: string;
  appAuthenticationPath: string;
  error: boolean;
  brandLogo: string;
  isLoading?: boolean;
};

export const TwoFactorRecoveryCodeForm = ({
  onVerify,
  backToLoginPath,
  appAuthenticationPath,
  error,
  brandLogo,
  isLoading,
}: TwoFactorRecoveryCodeFormProps) => {
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<TwoFactorRecoveryCodeFormSchemaType>({
    defaultValues: {
      recoveryCode: '',
    },
    resolver: zodResolver(twoFactorRecoveryCodeFormSchema),
  });

  const onSubmit = useCallback(() => {
    handleSubmit(
      ({ recoveryCode }) => {
        onVerify(recoveryCode);
      },
      (errors) => {
        console.log('Form errors: ', errors);
      }
    )();
  }, [handleSubmit, onVerify]);

  return (
    <AuthContainer backToLoginPath={backToLoginPath} brandLogo={brandLogo}>
      <Typography variant="h2">2-Factor Recovery Code</Typography>

      <Typography>Please enter a recovery code to login to your account.</Typography>

      <Stack component={'form'} onSubmit={handleSubmit(onSubmit)} spacing={2}>
        <FieldWrapper
          fieldId={'recoveryCode'}
          label={'Recovery Code'}
          error={!!errors.recoveryCode}
          errorMessage={errors.recoveryCode?.message}
          renderField={(error, id) => (
            <TextField
              id={id}
              {...register('recoveryCode')}
              fullWidth
              error={error}
              slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
            />
          )}
        />

        {error && <Alert severity={'error'}>Invalid code, please try again.</Alert>}

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Stack>
            <Typography>Cant access your code?</Typography>

            <Link to={appAuthenticationPath}>
              <Typography color={'info'}>App Authentication</Typography>
            </Link>
          </Stack>

          <Button variant={'contained'} color={'primary'} type={'submit'} loading={isLoading}>
            Verify Code
          </Button>
        </Stack>
      </Stack>
    </AuthContainer>
  );
};
