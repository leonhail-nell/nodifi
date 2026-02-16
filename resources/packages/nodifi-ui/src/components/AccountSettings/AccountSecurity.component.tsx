import { Divider, Stack } from '@mui/material';
import { AccountSettingsLayout, usePlatformContext } from '../..';
import { ChangePasswordForm } from './ChangePasswordForm.component';
import { ResetTwoFactorForm } from './ResetTwoFactorForm.component';

type AccountSecurityProps = {
  onResetTwoFactorPath: string;
};

export const AccountSecurity = ({ onResetTwoFactorPath }: AccountSecurityProps) => {
  const { isCustomerPortal, isIntroducerPortal } = usePlatformContext();

  return (
    <AccountSettingsLayout title={'Security'}>
      <Stack spacing={2} divider={<Divider />}>
        <ChangePasswordForm />

        {!isCustomerPortal && !isIntroducerPortal && <ResetTwoFactorForm onResetTwoFactorPath={onResetTwoFactorPath} />}
      </Stack>
    </AccountSettingsLayout>
  );
};
