import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import { Divider, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import { AccountDetails, AccountSecurity, PageContainer, PageHeader, PageTitleWithIcon } from '@nodifi/ui';

const AccountSettings = () => {
  const { user } = useAuth();

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4 }}>
      <PageHeader marginBottom={4}>
        <PageTitleWithIcon title={'My Account'} icon={AccountCircleOutlined}></PageTitleWithIcon>
      </PageHeader>

      <Stack spacing={{ xs: 2, md: 4 }} divider={<Divider />}>
        <AccountDetails firstName={user?.firstName} lastName={user?.lastName} email={user?.email} />

        <AccountSecurity onResetTwoFactorPath={paths.accountSettings.twoFactorSetup.href()} />
      </Stack>
    </PageContainer>
  );
};

export default AccountSettings;
