import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import { Divider, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import {
  AccountDetails,
  AccountSecurity,
  PageContainer,
  PageContent,
  PageFooter,
  PageHeader,
  PageTitleWithIcon,
  SecurityPrivacyLinks,
} from '@nodifi/ui';

const MyAccountPage = () => {
  const { user } = useAuth();

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ pt: '3vh' }}>
      <PageHeader marginBottom={4}>
        <PageTitleWithIcon title={'My Account'} icon={AccountCircleOutlined}></PageTitleWithIcon>
      </PageHeader>
      <PageContent>
        <Stack spacing={{ xs: 2, md: 4 }} divider={<Divider />}>
          <AccountDetails firstName={user?.firstName} lastName={user?.lastName} email={user?.email} />

          <AccountSecurity onResetTwoFactorPath={paths.myAccount.twoFactorSetup.href()} />
        </Stack>
      </PageContent>
      <PageFooter>
        <SecurityPrivacyLinks />
      </PageFooter>
    </PageContainer>
  );
};

export default MyAccountPage;
