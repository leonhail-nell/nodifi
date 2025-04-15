import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Button, Stack, TextField, Typography } from '@mui/material';
import { FormProvider, useForm } from 'react-hook-form';
import { ChangePasswordSchemaType, changePasswordSchema } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ChangePasswordRequirements } from './ChangePasswordRequirements.component';

export const ChangePassword = ({
  onSubmit,
  loading,
}: {
  onSubmit: (data: ChangePasswordSchemaType) => void;
  loading?: boolean;
}) => {
  const methods = useForm<ChangePasswordSchemaType>({
    resolver: zodResolver(changePasswordSchema),
    defaultValues: {
      password: undefined,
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

  return (
    <Stack spacing={2}>
      <Typography variant={'h6'}>Change Password</Typography>
      <FormProvider {...methods}>
        <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'password'}
            label={'Current Password'}
            error={!!errors.password}
            errorMessage={errors.password?.message}
            renderField={(error) => <TextField {...register('password')} error={error} type={'password'} />}
          />
        </LayoutGrid>
        <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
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
        </LayoutGrid>
        <ChangePasswordRequirements />
      </FormProvider>
      <Stack alignItems={'flex-end'}>
        <Box>
          <Button
            variant={'contained'}
            color={'primary'}
            loading={loading}
            onClick={() => handleSubmit(onSubmit, (errors) => console.error('Form errors: ', errors))()}
          >
            Set New Password
          </Button>
        </Box>
      </Stack>
    </Stack>
  );
};
