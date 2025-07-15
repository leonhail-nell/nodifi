import AccountCircleOutlined from '@mui/icons-material/AccountCircleOutlined';
import { Divider, Stack } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { AccountDetails, PageContainer, PageHeader, PageTitleWithIcon } from '@nodifi/ui';

const AccountSettings = () => {
  const { user } = useAuth();

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4 }}>
      <PageHeader marginBottom={4}>
        <PageTitleWithIcon title={'My Account'} icon={AccountCircleOutlined}></PageTitleWithIcon>
      </PageHeader>

      <Stack spacing={{ xs: 2, md: 4 }} divider={<Divider />}>
        <AccountDetails firstName={user?.firstName} lastName={user?.lastName} email={user?.email} />

        {/* TODO: Enable this after backend functionality has been completed */}
        {/* <AccountSecurity onSetNewPassword={() => undefined} onStartTwoFactorReset={mutate} /> */}
      </Stack>
    </PageContainer>
  );
};

export default AccountSettings;
