import { PageContainer, PageHeader, PageTitle } from '@/components';
import { AccountSettingsTabs } from '@/constants';
import { Stack, Tab, Tabs } from '@mui/material';
import { useState } from 'react';
import { Link, Outlet } from 'react-router-dom';

export const AccountSettingsLayout = () => {
  const [currentTab, setCurrentTab] = useState<string | false>(false);

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <PageTitle title="Account Settings" />
      </PageHeader>
      <Stack spacing={2}>
        <Stack direction={'row'} justifyContent={'space-between'} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tabs value={currentTab} variant={'scrollable'} scrollButtons={'auto'}>
            {AccountSettingsTabs.map((tab, index) => (
              <Tab label={tab.text} value={tab.value} component={Link} to={tab.to} key={index} />
            ))}
          </Tabs>
        </Stack>

        <Outlet context={[setCurrentTab]} />
      </Stack>
    </PageContainer>
  );
};
