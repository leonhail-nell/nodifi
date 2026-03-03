import BusinessCenter from '@mui/icons-material/BusinessCenter';
import LocalLibrary from '@mui/icons-material/LocalLibrary';
import SupportAgentOutlined from '@mui/icons-material/SupportAgentOutlined';
import { Box } from '@mui/material';
import { Link } from 'react-router';
import { NavigationCard } from '../Cards/NavigationCard.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const BrokerHubCards = () => {
  return (
    <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
      <Link to={'/broker-hub/lmg-commercial-finance-knowledge'}>
        <NavigationCard
          id={'commercialFinanceLink'}
          icon={BusinessCenter}
          type="vertical"
          title="LMG Commercial Finance Knowledge"
          description="Search and filter through lender policies for commercial finance."
          sx={{ height: '100%' }}
        />
      </Link>
      <Link to={'/broker-hub/lender-resources'}>
        <NavigationCard
          id={'lenderResoucesLink'}
          data-testid={'lenderResoucesLink'}
          icon={LocalLibrary}
          type="vertical"
          title="Lender Resources"
          description="Access lender resources including contacts, rate cards and policy documents."
          sx={{ height: '100%' }}
        />
      </Link>
      <Box
        component={'a'}
        href="https://help.asset.lmg.broker/"
        target="_blank"
        rel="noopener noreferrer"
        sx={{ textDecoration: 'none' }}
      >
        <NavigationCard
          id={'brokerResources'}
          icon={SupportAgentOutlined}
          type="vertical"
          title="Broker Resources"
          description="Access broker resources including compliance, commission schedules and invoicing information."
          sx={{ height: '100%' }}
        />
      </Box>
    </LayoutGrid>
  );
};
