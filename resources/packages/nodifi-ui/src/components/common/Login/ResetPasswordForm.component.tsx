import { Button, Stack, TextField, Typography } from '@mui/material';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AuthLayout } from './AuthLayout.component';
import { PasswordResetFormRequirements } from './ResetPasswordFormRequirements.component';

type ResetPasswordFormProps = {
  backToLoginPath: string;
};

export const ResetPasswordForm = ({ backToLoginPath }: ResetPasswordFormProps) => {
  const password = 'password'; // Replace with actual password state
  const repeatPassword = 'password'; // Replace with actual repeat password state

  return (
    <AuthLayout backToLoginPath={backToLoginPath}>
      <Typography variant="h2">Set New Password</Typography>

      <Typography>Please enter a new password for your account.</Typography>

      <Stack>
        <FieldWrapper
          fieldId={'email'}
          label={'Email Address'}
          renderField={(_, id) => <TextField id={id} fullWidth />}
        />

        <FieldWrapper
          fieldId={'newPassword'}
          label={'New Password'}
          renderField={(_, id) => <TextField id={id} fullWidth />}
        />

        <FieldWrapper
          fieldId={'repeatNewPassword'}
          label={'Repeat New Password'}
          renderField={(_, id) => <TextField id={id} fullWidth />}
        />
      </Stack>

      <PasswordResetFormRequirements password={password} repeatPassword={repeatPassword} />

      <Stack direction={'row'} justifyContent={'flex-end'} alignItems={'center'}>
        <Button variant={'contained'} color={'primary'}>
          Reset Password
        </Button>
      </Stack>
    </AuthLayout>
  );
};
