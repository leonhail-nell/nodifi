import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Link } from 'react-router-dom';
import { z } from 'zod';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthLayout } from './AuthLayout.component';

const twoFactorRecoveryCodeFormSchema = z.object({
  recoveryCode: z.string().min(1, 'Recovery code is required.'),
});

type TwoFactorRecoveryCodeFormSchemaType = z.infer<typeof twoFactorRecoveryCodeFormSchema>;

type TwoFactorRecoveryCodeFormProps = {
  onVerify: (recoveryCode: string) => void;
  backToLoginPath: string;
  appAuthenticationPath: string;
  error: boolean;
};

export const TwoFactorRecoveryCodeForm = ({
  onVerify,
  backToLoginPath,
  appAuthenticationPath,
  error,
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
    <AuthLayout backToLoginPath={backToLoginPath}>
      <Typography variant="h2">2-Factor Recovery Code</Typography>

      <Typography>Please enter a recovery code to login to your account.</Typography>

      <Stack component={'form'} onSubmit={handleSubmit(onSubmit)} spacing={2}>
        <FieldWrapper
          fieldId={'recoveryCode'}
          label={'Recovery Code'}
          error={!!errors.recoveryCode}
          errorMessage={errors.recoveryCode?.message}
          renderField={(error, id) => <TextField id={id} {...register('recoveryCode')} fullWidth error={error} />}
        />

        {error && <Alert severity={'error'}>Invalid code, please try again.</Alert>}

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Stack>
            <Typography>Cant access your code?</Typography>

            <Link to={appAuthenticationPath}>
              <Typography color={'info'}>App Authentication</Typography>
            </Link>
          </Stack>

          <Button variant={'contained'} color={'primary'} type={'submit'}>
            Verify Code
          </Button>
        </Stack>
      </Stack>
    </AuthLayout>
  );
};
