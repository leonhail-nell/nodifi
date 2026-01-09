import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import { Divider, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { AccountDetails, AccountSecurity, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const AccountSettings = () => {
  const { user } = useAuth();

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <PageHeader>
        <PageTitle title={'My Account'} icon={AccountCircleOutlined} />
      </PageHeader>

      <PageContent>
        <Stack spacing={{ xs: 2, md: 4 }} divider={<Divider />}>
          <AccountDetails firstName={user?.firstName} lastName={user?.lastName} email={user?.email} />

          <AccountSecurity onResetTwoFactorPath={paths.accountSettings.twoFactorSetup.href()} />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default AccountSettings;
