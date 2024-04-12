import {
  EquifaxEnableIntegrationDrawer,
  EquifaxReportCards,
  EquifaxReportIndex,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { LenderResultsLogo, Modal } from '@/constants';
import { useEquifaxCheck, useEquifaxEnable, useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { EquifaxThemeProvider } from '@/themes';
import { TabContext, TabList, TabPanel } from '@mui/lab';
import { Box, Button, Stack, Tab, Typography } from '@mui/material';
import { SyntheticEvent, useCallback, useMemo, useState } from 'react';

export const EquifaxPage = () => {
  const [tabValue, setTabValue] = useState('1');
  const [open, close] = useModal(Modal.EquifaxEnableIntegrationModal);
  const { data: equifaxCheck, isSuccess: isEquifaxCheckSuccess } = useEquifaxCheck();
  const enableEquifax = useEquifaxEnable();
  const canUseEquifax = useMemo(() => equifaxCheck?.enabled, [equifaxCheck?.enabled]);
  const { addNotification } = useNotifications();

  const handleSave = () => {
    enableEquifax.mutate(undefined, {
      onError: () => {
        addNotification({
          title: 'Unauthorised, please ask a group owner to enable this feature.',
          severity: 'error',
        });
        close();
      },
    });
  };

  const handleChangeTab = useCallback((_: SyntheticEvent, value: string) => {
    setTabValue(value);
  }, []);

  if (!isEquifaxCheckSuccess) return null;

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          logo={{
            src: LenderResultsLogo.equifax,
            alt: 'Equifax',
          }}
        />
      </PageHeader>
      <EquifaxThemeProvider>
        {canUseEquifax ? (
          <Stack>
            <TabContext value={tabValue}>
              <TabList onChange={handleChangeTab}>
                <Tab label="Available Reports" value="1" />
                <Tab label="Report History" value="2" />
              </TabList>
              <TabPanel value="1" sx={{ padding: 0 }}>
                <Stack pt={2}>
                  <EquifaxReportCards canUseEquifax={canUseEquifax} />
                </Stack>
              </TabPanel>
              <TabPanel value="2" sx={{ padding: 0 }}>
                <EquifaxReportIndex />
              </TabPanel>
            </TabContext>
          </Stack>
        ) : (
          <PageContent spacing={2}>
            <Typography variant="h2">Welcome to Equifax Tools!</Typography>
            <Typography variant="h4" color="text.secondary" mb={3}>
              This feature is not currently enabled for your account.
            </Typography>
            <Typography variant="h3">How to enable access</Typography>
            <Typography variant="label">
              To get access to Equifax reports with your portal a group owner needs to accept the terms and conditions
              for this feature. Once enabled all staff under your account will have access to run Equifax reports and
              access reports run by other users under your account.
            </Typography>
            <Box>
              <Button
                data-testid={`page-enable-equifax-button`}
                component="button"
                variant="contained"
                color="primary"
                onClick={open}
              >
                <Typography variant="button">Enable Equifax</Typography>
              </Button>
            </Box>
            <Typography variant="h3">Reports</Typography>
            <Typography variant="label">Once enabled you will have access to the following reports.</Typography>
            <EquifaxReportCards canUseEquifax={canUseEquifax} />
          </PageContent>
        )}
      </EquifaxThemeProvider>
      <EquifaxEnableIntegrationDrawer canUseEquifax={canUseEquifax} onSave={handleSave} />
    </PageContainer>
  );
};
