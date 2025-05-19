import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Button, Divider, Grid2 as Grid, Stack, TextField, Typography, useMediaQuery } from '@mui/material';
import { useForm } from 'react-hook-form';
import { AccountSettingsLayout } from '../..';
import { accountSecurityChangePasswordFormSchema } from '../../schemas';
import { ResetPasswordFormRequirements } from '../common/Login/ResetPasswordFormRequirements.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

type AccountSecurityProps = {
  onSetNewPassword: () => void;
  onStartTwoFactorReset: () => void;
};

export const AccountSecurity = ({ onSetNewPassword, onStartTwoFactorReset }: AccountSecurityProps) => {
  const isLargerThanMobile = useMediaQuery((theme) => theme.breakpoints.up('sm'));
  const {
    register,
    handleSubmit,
    watch,
    formState: { errors },
  } = useForm({
    defaultValues: {
      currentPassword: '',
      newPassword: '',
      repeatPassword: '',
    },
    mode: 'onBlur',
    resolver: zodResolver(accountSecurityChangePasswordFormSchema),
  });

  const [newPassword, repeatPassword] = watch(['newPassword', 'repeatPassword']);

  return (
    <AccountSettingsLayout title={'Security'}>
      <Box marginBottom={2}>
        <Typography variant={'h6'}>Change Password</Typography>
      </Box>

      <Stack spacing={2} divider={<Divider />}>
        <Stack spacing={2}>
          <Grid container columnSpacing={2}>
            <Grid
              size={{
                xs: 12,
                sm: 6,
              }}
            >
              <FieldWrapper
                fieldId={'currentPassword'}
                label={'Current Password'}
                error={!!errors.currentPassword}
                errorMessage={errors.currentPassword?.message}
                renderField={(error, id) => (
                  <TextField fullWidth id={id} error={error} {...register('currentPassword')} type={'password'} />
                )}
              />
            </Grid>

            {isLargerThanMobile && <Grid size={6} />}

            <Grid
              size={{
                xs: 12,
                sm: 6,
              }}
            >
              <FieldWrapper
                fieldId={'newPassword'}
                label={'New Password'}
                error={!!errors.newPassword}
                errorMessage={errors.newPassword?.message}
                renderField={(error, id) => (
                  <TextField fullWidth id={id} error={error} {...register('newPassword')} type={'password'} />
                )}
              />
            </Grid>

            <Grid
              size={{
                xs: 12,
                sm: 6,
              }}
            >
              <FieldWrapper
                fieldId={'repeatPassword'}
                label={'Repeat New Password'}
                error={!!errors.repeatPassword}
                errorMessage={errors.repeatPassword?.message}
                renderField={(error, id) => (
                  <TextField fullWidth id={id} error={error} {...register('repeatPassword')} type={'password'} />
                )}
              />
            </Grid>
          </Grid>

          <ResetPasswordFormRequirements password={newPassword} repeatPassword={repeatPassword} />

          <Stack direction={'row-reverse'}>
            <Button variant={'contained'} onClick={handleSubmit(onSetNewPassword)}>
              Set New Password
            </Button>
          </Stack>
        </Stack>

        <Stack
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
        </Stack>
      </Stack>
    </AccountSettingsLayout>
  );
};
