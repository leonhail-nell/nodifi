import BusinessCenter from '@mui/icons-material/BusinessCenter';
import CarRental from '@mui/icons-material/CarRental';
import CollectionsBookmark from '@mui/icons-material/CollectionsBookmark';
import LocalLibrary from '@mui/icons-material/LocalLibrary';
import { Box } from '@mui/material';
import { brokerHub as paths } from '@nodifi/paths/shared/brokerHub.paths';
import { Link } from 'react-router';
import { useCurrentUser } from '../../hooks';
import { NavigationCard } from '../Cards/NavigationCard.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const BrokerHubCards = () => {
  const { isNewCrm, isMyCRM } = useCurrentUser();

  return (
    <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
      {!isNewCrm && (
        <Link to={paths.brokerHub.lmgAssetFinanceKnowledge.path}>
          <NavigationCard
            id={'assetFinanceLink'}
            icon={CarRental}
            type="vertical"
            title="LMG Asset Finance Knowledge"
            description="Search and filter through lender policies for consumer and commercial asset finance."
            sx={{ height: '100%' }}
          />
        </Link>
      )}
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

      <Link to={paths.brokerHub.brokerResources.path}>
        <NavigationCard
          id={'brokerResourcesBox'}
          icon={CollectionsBookmark}
          type="vertical"
          title="LMG Commercial Broker Resources"
          description="Access commercial broker resources including compliance, commission schedules and invoicing information."
          sx={{ height: '100%' }}
        />
      </Link>

      {!isMyCRM && (
        <Box
          component={'a'}
          href="https://help.asset.lmg.broker/"
          target="_blank"
          rel="noopener noreferrer"
          sx={{ textDecoration: 'none' }}
        >
          <NavigationCard
            id={'brokerResourcesFreshdesk'}
            icon={CollectionsBookmark}
            type="vertical"
            title="Broker Resources"
            description="Access broker resources including compliance commission schedules and invoicing."
            sx={{ height: '100%' }}
          />
        </Box>
      )}
    </LayoutGrid>
  );
};
