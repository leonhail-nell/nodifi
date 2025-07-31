import { Divider, Stack } from '@mui/material';
import { AccountSettingsLayout } from '../..';
import { ChangePasswordForm } from './ChangePasswordForm.component';
import { ResetTwoFactorForm } from './ResetTwoFactorForm.component';

type AccountSecurityProps = {
  onResetTwoFactorPath: string;
};

export const AccountSecurity = ({ onResetTwoFactorPath }: AccountSecurityProps) => {
  return (
    <AccountSettingsLayout title={'Security'}>
      <Stack spacing={2} divider={<Divider />}>
        <ChangePasswordForm />

        <ResetTwoFactorForm onResetTwoFactorPath={onResetTwoFactorPath} />
      </Stack>
    </AccountSettingsLayout>
  );
};
