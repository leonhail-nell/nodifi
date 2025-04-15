import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link } from 'react-router-dom';
import { ForgotPasswordFormSchemaType, forgotPasswordFormSchema } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const ForgotPasswordForm = ({ onNext }: { onNext: (data: ForgotPasswordFormSchemaType) => void }) => {
  const methods = useForm<ForgotPasswordFormSchemaType>({
    resolver: zodResolver(forgotPasswordFormSchema),
    defaultValues: {
      email: undefined,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    register,
    formState: { errors },
  } = methods;

  const handleNext = useCallback(() => {
    handleSubmit(onNext, (errors) => console.error('Form errors: ', errors))();
  }, [handleSubmit, onNext]);

  return (
    <Stack spacing={2}>
      <Typography>
        If you have forgotten your password you can enter your email address below to receive an email with instructions
        to reset your password.
      </Typography>
      <FormProvider {...methods}>
        <FieldWrapper
          fieldId={'email'}
          label={'Email Address'}
          error={!!errors.email}
          errorMessage={errors.email?.message}
          renderField={(error) => <TextField {...register('email')} error={error} />}
        />
      </FormProvider>
      <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
        <Link to={'/login'} style={{ textDecoration: 'none' }}>
          <Button variant={'light'} color={'primary'}>
            Back
          </Button>
        </Link>
        <Button variant={'contained'} color={'primary'} onClick={handleNext}>
          Next
        </Button>
      </Stack>
    </Stack>
  );
};
