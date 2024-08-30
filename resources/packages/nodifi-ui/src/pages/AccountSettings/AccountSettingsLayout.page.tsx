import { NavigationBack, PageContainer, PageHeader, PageTitle } from '@/components';
import { AccountSettingsTabs, NodifiIntegrations } from '@/constants';
import { useEmbed } from '@/hooks';
import { Stack, Tab, Tabs } from '@mui/material';
import { useState } from 'react';
import { Link, Outlet, useNavigate } from 'react-router-dom';

export const AccountSettingsLayout = () => {
  const [currentTab, setCurrentTab] = useState<string | false>(false);
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        {isContext(NodifiIntegrations.salesforce) && (
          <NavigationBack label="Back" buttonProps={{ onClick: () => navigate(-1) }} />
        )}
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
