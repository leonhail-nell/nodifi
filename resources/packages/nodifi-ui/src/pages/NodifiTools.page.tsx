import AccountTree from '@mui/icons-material/AccountTree';
import Calculate from '@mui/icons-material/Calculate';
import DirectionsCar from '@mui/icons-material/DirectionsCar';
import ManageAccounts from '@mui/icons-material/ManageAccounts';
import MapsHomeWork from '@mui/icons-material/MapsHomeWork';
import RequestQuote from '@mui/icons-material/RequestQuote';
import Search from '@mui/icons-material/Search';
import { Box, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';
import { BrokerHubCards, LayoutGrid, NavigationCard, PageContainer, PageHeader, PageTitle } from '../components';
import { NodifiIntegrations } from '../constants';
import { useEmbed, useFeatureAccess } from '../hooks';

export const NodifiTools = () => {
  const { isAccessible } = useFeatureAccess();
  const { isContext } = useEmbed();

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Nodifi Tools" />
      </PageHeader>

      <Stack spacing={4}>
        {isContext(NodifiIntegrations.salesforce) ? (
          <Stack spacing={1}>
            <Typography variant="h4">Broker Hub</Typography>
            <BrokerHubCards />
          </Stack>
        ) : null}
        <Stack spacing={1}>
          <Typography variant="h4">General Tools</Typography>
          <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <Link to={'/glass-guide'}>
              <NavigationCard
                id={'glassGuide'}
                icon={DirectionsCar}
                type="vertical"
                title="Glass's Guide"
                description="Get vehicle information and price guidelines"
                sx={{ height: '100%' }}
              />
            </Link>
            <Link to={'/abr/search/abn'}>
              <NavigationCard
                id={'abnLookup'}
                icon={Search}
                type="vertical"
                title="ABN Lookup"
                description="Search the Australian Business Register database to find ABN’s and their company details."
                sx={{ height: '100%' }}
              />
            </Link>
            {isAccessible('canSelectQuote') ? (
              <Link to={'/quotes/create'}>
                <NavigationCard
                  id={'quoteTool'}
                  icon={RequestQuote}
                  type="vertical"
                  title="Quote Tool"
                  description="Run an instant quote for a scenario requiring minimal data."
                  sx={{ height: '100%' }}
                />
              </Link>
            ) : null}
          </LayoutGrid>
        </Stack>
        <Stack spacing={1}>
          <Typography variant="h4">Consumer Lending</Typography>
          <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            {isAccessible('serviceabilityCalculator') ? (
              <Link to={'/servicing-calculator'}>
                <NavigationCard
                  id={'servicingCalculator'}
                  icon={Calculate}
                  type="vertical"
                  title="Servicing Calculator"
                  description="Quickly identify lender options based on high level application information."
                  sx={{ height: '100%' }}
                />
              </Link>
            ) : null}
            <Link to={'/ytd-calculator'}>
              <NavigationCard
                id={'payCalculator'}
                icon={MapsHomeWork}
                type="vertical"
                title="Year to Date Pay Calculator"
                description="Calculate the gross or net income for an individual based on a single payslip."
                sx={{ height: '100%' }}
              />
            </Link>
          </LayoutGrid>
        </Stack>
        <Stack spacing={1}>
          <Typography variant="h4">Commercial Tools</Typography>
          <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <Link to={'/simplekyc'}>
              <NavigationCard
                id={'simpleKyc'}
                icon={AccountTree}
                type="vertical"
                title="Simple KYC"
                description="Generate a real-time Ultimate Beneficial Ownership and Due Diligence report to address you AML/CTF obligations."
                sx={{ height: '100%' }}
              />
            </Link>
          </LayoutGrid>
        </Stack>
        {isContext(NodifiIntegrations.salesforce) ? (
          <Stack spacing={1}>
            <Typography variant="h4">Account Management</Typography>
            <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
              <Box component="a" href="/settings/user">
                <NavigationCard
                  id={'editMyAccount'}
                  icon={ManageAccounts}
                  type="vertical"
                  title="Edit My Account"
                  description="Manage your account and integration settings for lender API’s."
                  sx={{ height: '100%' }}
                />
              </Box>
            </LayoutGrid>
          </Stack>
        ) : null}
      </Stack>
    </PageContainer>
  );
};
export default NodifiTools;
