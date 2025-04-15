import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { PasswordResetFormSchemaType, passwordResetFormSchema } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PasswordResetFormRequirements } from './PasswordResetFormRequirements.component';

export const PasswordResetForm = ({ onReset }: { onReset: () => void }) => {
  const methods = useForm<PasswordResetFormSchemaType>({
    resolver: zodResolver(passwordResetFormSchema),
    defaultValues: {
      email: undefined,
      newPassword: undefined,
      confirmNewPassword: undefined,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    register,
    formState: { errors },
  } = methods;

  const handleReset = useCallback(() => {
    handleSubmit(onReset, (errors) => console.error('Form errors: ', errors))();
  }, [handleSubmit, onReset]);

  return (
    <Stack spacing={2}>
      <Typography>Please enter a new password for your account.</Typography>
      <FormProvider {...methods}>
        <FieldWrapper
          fieldId={'email'}
          label={'Email Address'}
          error={!!errors.email}
          errorMessage={errors.email?.message}
          renderField={(error) => <TextField {...register('email')} error={error} disabled />}
        />
        <FieldWrapper
          fieldId={'newPassword'}
          label={'New Password'}
          error={!!errors.newPassword}
          errorMessage={errors.newPassword?.message}
          renderField={(error) => <TextField {...register('newPassword')} error={error} type={'password'} />}
        />
        <FieldWrapper
          fieldId={'confirmNewPassword'}
          label={'Repeat New Password'}
          error={!!errors.confirmNewPassword}
          errorMessage={errors.confirmNewPassword?.message}
          renderField={(error) => <TextField {...register('confirmNewPassword')} error={error} type={'password'} />}
        />
        <PasswordResetFormRequirements />
      </FormProvider>
      <Stack direction={'row'} alignItems={'center'} justifyContent={'flex-end'}>
        <Button variant={'contained'} color={'primary'} onClick={handleReset}>
          Reset Password
        </Button>
      </Stack>
    </Stack>
  );
};
