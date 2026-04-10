import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Divider, Stack, TextField, Typography, useMediaQuery } from '@mui/material';
import { isValidationError } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import {
  ENABLE_1PASSWORD_AUTOCOMPLETE,
  LayoutGrid,
  LayoutGridItem,
  useNotifications,
  useUpdatePassword,
  ValidationErrorResponse,
} from '../..';
import { accountSecurityChangePasswordFormSchema, AccountSecurityChangePasswordFormSchemaType } from '../../schemas';
import { ResetPasswordFormRequirements } from '../common/Login/ResetPasswordFormRequirements.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const ChangePasswordForm = () => {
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
    if (isValidationError<ValidationErrorResponse>(error)) {
      return error.response?.data.message;
    }

    return 'Error updating password, Please try again';
  }, [error]);

  return (
    <Stack spacing={2} divider={<Divider />}>
      <Stack spacing={2}>
        <Typography variant={'h6'}>Change Password</Typography>
        <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, md: 6 }}>
          <FieldWrapper
            fieldId={'currentPassword'}
            label={'Current Password'}
            error={!!errors.currentPassword}
            errorMessage={errors.currentPassword?.message}
            renderField={(error, id) => (
              <TextField
                fullWidth
                id={id}
                error={error}
                {...register('currentPassword')}
                type={'password'}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
            )}
          />

          {isLargerThanMobile && <LayoutGridItem size={6} />}

          <FieldWrapper
            fieldId={'password'}
            label={'New Password'}
            error={!!errors.password}
            errorMessage={errors.password?.message}
            renderField={(error, id) => (
              <TextField
                fullWidth
                id={id}
                error={error}
                {...register('password')}
                type={'password'}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'passwordConfirmation'}
            label={'Repeat New Password'}
            error={!!errors.passwordConfirmation}
            errorMessage={errors.passwordConfirmation?.message}
            renderField={(error, id) => (
              <TextField
                fullWidth
                id={id}
                error={error}
                {...register('passwordConfirmation')}
                type={'password'}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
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
    </Stack>
  );
};
