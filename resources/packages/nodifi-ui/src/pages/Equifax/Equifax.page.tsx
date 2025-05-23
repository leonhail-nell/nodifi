import TabContext from '@mui/lab/TabContext';
import TabList from '@mui/lab/TabList';
import TabPanel from '@mui/lab/TabPanel';
import { Box, Button, Stack, Tab, Typography } from '@mui/material';
import { EquifaxEnumsProduct } from '@nodifi/types';
import reject from 'lodash/reject';
import { useCallback, useMemo, useState } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import {
  EquifaxEnableIntegrationDrawer,
  EquifaxReportCard,
  EquifaxReportIndex,
  LayoutGrid,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { EquifaxReportRouteMap, EquifaxTabs, LenderResultsLogo, Modal, NodifiIntegrations } from '../../constants';
import { useCurrentUser, useEmbed, useEquifaxEnable, useEquifaxProducts, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { EquifaxThemeProvider } from '../../themes';
import { palette as equifaxPalette } from '../../themes/equifax/palette';

export const EquifaxPage = () => {
  const location = useLocation();
  const { state } = location;
  const [tabValue, setTabValue] = useState(state?.tab ?? EquifaxTabs.AvailableReports);
  const [open, close] = useModal(Modal.EquifaxEnableIntegrationModal);
  const { addNotification } = useNotifications();
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  const { mutate: enableEquifax } = useEquifaxEnable();
  const { data: currentUser } = useCurrentUser();
  const { data: products } = useEquifaxProducts();

  const canUseEquifax = useMemo(
    () => currentUser?.user?.defaultGroup?.canUseEquifax,
    [currentUser?.user?.defaultGroup?.canUseEquifax]
  );

  const handleSave = () => {
    enableEquifax(undefined, {
      onSuccess() {
        addNotification({
          title: 'Successfully enabled Equifax integration.',
          severity: 'success',
        });
        close();
      },
      onError: () => {
        addNotification({
          title: 'Unauthorised, please ask a group owner to enable this feature.',
          severity: 'error',
        });
        close();
      },
    });
  };

  const handleNavigate = useCallback(
    (product: App.Equifax.Data.ProductData) => {
      navigate(EquifaxReportRouteMap[product.title]);
    },
    [navigate]
  );

  const availableProducts = useMemo(() => {
    if (!products) return [];

    return reject(
      products,
      (product) => product.title === EquifaxEnumsProduct.ScoreSeeker && !currentUser?.user?.userSettings?.internal
    );
  }, [currentUser?.user?.userSettings?.internal, products]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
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
              <TabList
                onChange={(_, v) => setTabValue(v)}
                sx={{ borderBottom: 1, borderColor: 'divider' }}
                TabIndicatorProps={{
                  sx: () => ({
                    backgroundColor: equifaxPalette.light.primary.main,
                  }),
                }}
              >
                <Tab label="Available Reports" value={EquifaxTabs.AvailableReports} />
                <Tab label="Report History" value={EquifaxTabs.ReportHistory} />
              </TabList>
              <TabPanel value={EquifaxTabs.AvailableReports} sx={{ padding: 0 }}>
                <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }} paddingTop={2}>
                  {availableProducts.map((product) => (
                    <EquifaxReportCard product={product} onClick={handleNavigate} />
                  ))}
                </LayoutGrid>
              </TabPanel>
              <TabPanel value={EquifaxTabs.ReportHistory} sx={{ padding: 0 }}>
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

            <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }} paddingTop={2}>
              {availableProducts.map((product) => (
                <EquifaxReportCard product={product} />
              ))}
            </LayoutGrid>
          </PageContent>
        )}
      </EquifaxThemeProvider>
      <EquifaxEnableIntegrationDrawer canUseEquifax={canUseEquifax} onSave={handleSave} />
    </PageContainer>
  );
};
