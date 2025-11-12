import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, FormHelperText, Stack, TextField, Typography } from '@mui/material';
import { getServerError } from '@nodifi/utils';
import { isAxiosError } from 'axios';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { Link } from 'react-router-dom';
import { accountCreatedFormSchema } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthContainer } from './AuthContainer.component';
import { ResetPasswordFormRequirements } from './ResetPasswordFormRequirements.component';

type AccountSetupFormProps = {
  backToLoginPath: string;
  email: string | null;
  onPasswordReset: (email: string, password: string, repeatPassword: string, termsOfUse: boolean) => void;
  error?: boolean;
  failureReason?: unknown;
  brandLogo: string;
  isLoading?: boolean;
  privacyPolicyUrl?: string;
  termsOfUseUrl?: string;
};

export const AccountSetupForm = ({
  backToLoginPath,
  email,
  onPasswordReset,
  error,
  failureReason,
  brandLogo,
  isLoading,
  privacyPolicyUrl,
  termsOfUseUrl,
}: AccountSetupFormProps) => {
  const {
    register,
    handleSubmit,
    watch,
    control,
    formState: { errors },
  } = useForm({
    defaultValues: {
      email: email ?? '',
      password: '',
      repeatPassword: '',
      termsOfUse: false,
    },
    mode: 'onBlur',
    resolver: zodResolver(accountCreatedFormSchema),
  });

  const handlePasswordReset = useCallback(
    ({
      email,
      password,
      repeatPassword,
      termsOfUse,
    }: {
      email: string;
      password: string;
      repeatPassword: string;
      termsOfUse: boolean;
    }) => {
      onPasswordReset(email, password, repeatPassword, termsOfUse);
    },
    [onPasswordReset]
  );

  const [password, repeatPassword] = watch(['password', 'repeatPassword', 'termsOfUse']);

  const errorMessage = useMemo(
    () => (isAxiosError(failureReason) ? getServerError(failureReason) : 'Account setup failed. Please try again.'),
    [failureReason]
  );

  return (
    <AuthContainer backToLoginPath={backToLoginPath} brandLogo={brandLogo}>
      <Typography variant="h2">Account Setup</Typography>

      <Stack
        component={'form'}
        onSubmit={handleSubmit(handlePasswordReset, (errors) => console.log('errors', errors))}
        spacing={2}
      >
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
              <TextField id={id} error={error} fullWidth {...register('password')} type={'password'} />
            )}
          />

          <FieldWrapper
            fieldId={'repeatNewPassword'}
            label={'Repeat New Password'}
            error={!!errors.repeatPassword}
            errorMessage={errors.repeatPassword?.message}
            renderField={(error, id) => (
              <TextField id={id} error={error} fullWidth {...register('repeatPassword')} type={'password'} />
            )}
          />
        </Stack>

        <ResetPasswordFormRequirements password={password} repeatPassword={repeatPassword} />

        {termsOfUseUrl && privacyPolicyUrl && (
          <Stack>
            <Stack direction={'row'} alignItems={'center'}>
              <CheckboxField control={control} name={'termsOfUse'} sx={{ marginLeft: -1 }} />

              <Typography sx={{ mb: 0.25 }}>
                I agree to the{' '}
                <Link to={termsOfUseUrl} target="_blank">
                  <Typography component={'span'} color={'info'}>
                    Privacy Policy
                  </Typography>
                </Link>{' '}
                and{' '}
                <Link to={privacyPolicyUrl} target="_blank">
                  <Typography component={'span'} color={'info'}>
                    Terms and Conditions of Use
                  </Typography>
                </Link>
              </Typography>
            </Stack>

            {!!errors.termsOfUse && <FormHelperText error>{errors.termsOfUse.message}</FormHelperText>}
          </Stack>
        )}

        {error && <Alert severity={'error'}>{errorMessage}</Alert>}

        <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
          <Button variant={'contained'} color={'primary'} type={'submit'} loading={isLoading}>
            Next
          </Button>
        </Stack>
      </Stack>
    </AuthContainer>
  );
};
