import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Box, Button, Divider, Stack, TextField, Typography, useMediaQuery } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import {
  AccountSettingsLayout,
  isValidationError,
  LayoutGrid,
  LayoutGridItem,
  useNotifications,
  useUpdatePassword,
} from '../..';
import { accountSecurityChangePasswordFormSchema, AccountSecurityChangePasswordFormSchemaType } from '../../schemas';
import { ResetPasswordFormRequirements } from '../common/Login/ResetPasswordFormRequirements.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const AccountSecurity = () => {
  const { mutate, isError, error } = useUpdatePassword();
  const { addNotification } = useNotifications();

  const isLargerThanMobile = useMediaQuery((theme) => theme.breakpoints.up('sm'));
  const {
    register,
    handleSubmit,
    watch,
    reset,
    formState: { errors },
  } = useForm<AccountSecurityChangePasswordFormSchemaType>({
    defaultValues: {
      currentPassword: '',
      password: '',
      passwordConfirmation: '',
    },
    mode: 'onBlur',
    resolver: zodResolver(accountSecurityChangePasswordFormSchema),
  });

  const handleUpdatePassword = useCallback(
    ({
      currentPassword,
      password,
      passwordConfirmation,
    }: {
      currentPassword: string;
      password: string;
      passwordConfirmation: string;
    }) => {
      mutate(
        { currentPassword, password, passwordConfirmation },
        {
          onSuccess: () => {
            reset({
              currentPassword: '',
              password: '',
              passwordConfirmation: '',
            });
            addNotification({
              description: 'Successfully Updated Password',
              severity: 'success',
            });
          },
        }
      );
    },
    [addNotification, mutate, reset]
  );

  const [password, passwordConfirmation] = watch(['password', 'passwordConfirmation']);

  const errorMessage = useMemo(() => {
    if (isValidationError(error)) {
      return error.response?.data.message;
    }

    return 'Error updating password, Please try again';
  }, [error]);

  return (
    <AccountSettingsLayout title={'Security'}>
      <Box marginBottom={2}>
        <Typography variant={'h6'}>Change Password</Typography>
      </Box>

      <Stack spacing={2} divider={<Divider />}>
        <Stack spacing={2}>
          <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, md: 6 }}>
            <FieldWrapper
              fieldId={'currentPassword'}
              label={'Current Password'}
              error={!!errors.currentPassword}
              errorMessage={errors.currentPassword?.message}
              renderField={(error, id) => (
                <TextField fullWidth id={id} error={error} {...register('currentPassword')} type={'password'} />
              )}
            />

            {isLargerThanMobile && <LayoutGridItem size={6} />}

            <FieldWrapper
              fieldId={'password'}
              label={'New Password'}
              error={!!errors.password}
              errorMessage={errors.password?.message}
              renderField={(error, id) => (
                <TextField fullWidth id={id} error={error} {...register('password')} type={'password'} />
              )}
            />

            <FieldWrapper
              fieldId={'passwordConfirmation'}
              label={'Repeat New Password'}
              error={!!errors.passwordConfirmation}
              errorMessage={errors.passwordConfirmation?.message}
              renderField={(error, id) => (
                <TextField fullWidth id={id} error={error} {...register('passwordConfirmation')} type={'password'} />
              )}
            />
          </LayoutGrid>

          <ResetPasswordFormRequirements password={password} repeatPassword={passwordConfirmation} />

          {isError && <Alert severity="error">{errorMessage}</Alert>}

          <Stack direction={'row-reverse'}>
            <Button variant={'contained'} onClick={handleSubmit(handleUpdatePassword)}>
              Set New Password
            </Button>
          </Stack>
        </Stack>

        {/* <Stack
          direction={{
            xs: 'column',
            sm: 'row',
          }}
          spacing={{
            xs: 2,
            sm: 5,
          }}
        >
          <Stack spacing={1.5}>
            <Typography variant={'h6'}>Reset Two Factor Authentication</Typography>

            <Typography>
              By resetting your 2-factor authentication code your previous 2-factor tokens will be invalidated and no
              longer work. This option should only be used if you no longer have access to your previous token generator
              or the generator has been compromised.
            </Typography>
          </Stack>

          <Box>
            <Button variant={'contained'} onClick={onStartTwoFactorReset}>
              Start
            </Button>
          </Box>
        </Stack> */}
      </Stack>
    </AccountSettingsLayout>
  );
};
