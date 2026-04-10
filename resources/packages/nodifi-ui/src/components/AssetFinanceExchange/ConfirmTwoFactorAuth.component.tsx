import { zodResolver } from '@hookform/resolvers/zod';
import Info from '@mui/icons-material/Info';
import { Alert, AlertTitle, Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { ENABLE_1PASSWORD_AUTOCOMPLETE } from '../../constants';
import { ConfirmTwoFactorAuthSchemaType, confirmTwoFactorAuthSchema } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const ConfirmTwoFactorAuth = ({
  onVerify,
  isError,
}: {
  onVerify: (data: ConfirmTwoFactorAuthSchemaType) => void;
  isError?: boolean;
}) => {
  const [authCode, setAuthCode] = useState(true);

  const methods = useForm<ConfirmTwoFactorAuthSchemaType>({
    resolver: zodResolver(confirmTwoFactorAuthSchema),
    defaultValues: {
      authenticationCode: undefined,
      recoveryCode: undefined,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    register,
    formState: { errors },
  } = methods;

  const handleVerify = useCallback(() => {
    handleSubmit(onVerify, (errors) => console.error('Form errors: ', errors))();
  }, [handleSubmit, onVerify]);

  return (
    <Stack spacing={2}>
      <Typography>Please enter a recovery code to login to your account.</Typography>

      <FormProvider {...methods}>
        {authCode ? (
          <FieldWrapper
            fieldId={'authenticationCode'}
            label={'Authentication Code'}
            error={!!errors.authenticationCode}
            errorMessage={errors.authenticationCode?.message}
            renderField={(error) => (
              <TextField
                {...register('authenticationCode')}
                error={error}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
            )}
          />
        ) : (
          <FieldWrapper
            fieldId={'recoveryCode'}
            label={'Recovery Code'}
            error={!!errors.recoveryCode}
            errorMessage={errors.recoveryCode?.message}
            renderField={(error) => (
              <TextField
                {...register('recoveryCode')}
                error={error}
                slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
              />
            )}
          />
        )}
      </FormProvider>

      {isError && (
        <Alert icon={<Info fontSize={'small'} />} severity={'error'} sx={{ width: '100%' }}>
          <AlertTitle>Invalid code, please try again.</AlertTitle>
        </Alert>
      )}

      <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
        <Stack>
          <Typography variant={'small'} color={'text.secondary'}>
            Cant access your code?
          </Typography>
          <Typography
            variant={'small'}
            sx={(theme) => ({ color: theme.palette.info.main, ':hover': { cursor: 'pointer' } })}
            onClick={() => setAuthCode(!authCode)}
          >
            {authCode ? 'Use Recovery Code' : 'App Authentication'}
          </Typography>
        </Stack>
        <Button variant={'contained'} color={'primary'} onClick={handleVerify}>
          Verify Code
        </Button>
      </Stack>
    </Stack>
  );
};
