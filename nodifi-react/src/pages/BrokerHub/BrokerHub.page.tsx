import { LayoutGrid, NavigationCard, PageContainer, PageHeader, PageTitle } from '@/components';
import { BusinessCenter, CarRental, CollectionsBookmark, LocalLibrary } from '@mui/icons-material';
import { Link } from 'react-router-dom';

export const BrokerHubPage = () => {
  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Broker Hub" />
      </PageHeader>

      <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <Link to={'/broker-hub/lmg-asset-finance-knowledge'}>
          <NavigationCard
            id={'assetFinanceLink'}
            icon={CarRental}
            type="vertical"
            title="LMG Asset Finance Knowledge"
            description="Search and filter through lender policies for consumer and commercial asset finance."
            sx={{ height: '100%' }}
          />
        </Link>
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
            data-testid={'lenderResoucesLink'}
            icon={LocalLibrary}
            type="vertical"
            title="Lender Resources"
            description="Access lender resources including contacts, rate cards and policy documents."
            sx={{ height: '100%' }}
          />
        </Link>
        <Link to={'/broker-hub/broker-resources'}>
          <NavigationCard
            icon={CollectionsBookmark}
            type="vertical"
            title="Broker Resources"
            description="Access broker resources including compliance, commision schedules and invoicing information."
            sx={{ height: '100%' }}
          />
        </Link>
      </LayoutGrid>
    </PageContainer>
  );
};
