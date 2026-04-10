import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Stack, TextField, Typography } from '@mui/material';
import { isValidationError } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { ENABLE_1PASSWORD_AUTOCOMPLETE, useResetTwoFactor, ValidationErrorResponse } from '../..';
import { accountSecurityResetTwoFactorFormSchema, AccountSecurityResetTwoFactorFormSchema } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

type AccountSecurityProps = {
  onResetTwoFactorPath: string;
};

export const ResetTwoFactorForm = ({ onResetTwoFactorPath }: AccountSecurityProps) => {
  const {
    mutate: resetTwoFactor,
    isError: resetTwoFactorIsError,
    error: resetTwoFactorError,
    isPending: resetTwoFactorIsPending,
  } = useResetTwoFactor();
  const navigate = useNavigate();

  const handleTwoFactorResetPassword = useCallback(
    ({ currentPassword }: { currentPassword: string }) => {
      resetTwoFactor(
        { password: currentPassword },
        {
          onSuccess: () => navigate(onResetTwoFactorPath),
        }
      );
    },
    [navigate, onResetTwoFactorPath, resetTwoFactor]
  );

  const {
    register: resetTwoFactorFormRegister,
    handleSubmit: resetTwoFactorFormHandleSubmit,
    formState: { errors: resetTwoFactorFormErrors },
  } = useForm<AccountSecurityResetTwoFactorFormSchema>({
    defaultValues: {
      currentPassword: '',
    },
    mode: 'onBlur',
    resolver: zodResolver(accountSecurityResetTwoFactorFormSchema),
  });

  const twoFactorErrorMessage = useMemo(() => {
    if (isValidationError<ValidationErrorResponse>(resetTwoFactorError)) {
      return resetTwoFactorError.response?.data.message;
    }

    return 'Error updating password, Please try again';
  }, [resetTwoFactorError]);

  return (
    <Stack spacing={1}>
      <Stack spacing={1.5}>
        <Typography variant={'h6'}>Reset Two Factor Authentication</Typography>

        <Typography>
          By resetting your 2-factor authentication code your previous 2-factor tokens will be invalidated and no longer
          work. This option should only be used if you no longer have access to your previous token generator or the
          generator has been compromised.
        </Typography>

        <FieldWrapper
          fieldId={'resetTwoFactorFormCurrentPassword'}
          label={'Current Password'}
          error={!!resetTwoFactorFormErrors.currentPassword}
          errorMessage={resetTwoFactorFormErrors.currentPassword?.message}
          renderField={(error, id) => (
            <TextField
              fullWidth
              id={id}
              error={error}
              {...resetTwoFactorFormRegister('currentPassword')}
              type={'password'}
              slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
            />
          )}
        />
      </Stack>

      {resetTwoFactorIsError && <Alert severity="error">{twoFactorErrorMessage}</Alert>}

      <Stack direction={'row-reverse'}>
        <Button
          variant={'contained'}
          onClick={resetTwoFactorFormHandleSubmit(handleTwoFactorResetPassword)}
          loading={resetTwoFactorIsPending}
        >
          Start
        </Button>
      </Stack>
    </Stack>
  );
};
