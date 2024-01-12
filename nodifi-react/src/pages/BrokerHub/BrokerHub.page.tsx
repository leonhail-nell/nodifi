import { LayoutGrid, NavigationCard, PageContainer, PageHeader, PageTitle } from '@/components';
import { BusinessCenter, CarRental, CollectionsBookmark, LocalLibrary } from '@mui/icons-material';
import { useNavigate } from 'react-router-dom';

export const BrokerHubPage = () => {
  const navigate = useNavigate();

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Broker Hub" />
      </PageHeader>

      <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <NavigationCard
          id={'assetFinanceLink'}
          icon={CarRental}
          type="vertical"
          title="LMG Asset Finance Knowledge"
          description="Search and filter through lender policies for consumer and commercial asset finance."
          onClick={() => navigate('/broker-hub/lmg-asset-finance-knowledge')}
          sx={{ height: '100%' }}
        />
        <NavigationCard
          id={'commercialFinanceLink'}
          icon={BusinessCenter}
          type="vertical"
          title="LMG Commercial Finance Knowledge"
          description="Search and filter through lender policies for commercial finance."
          onClick={() => navigate('/broker-hub/lmg-commercial-finance-knowledge')}
          sx={{ height: '100%' }}
        />
        <NavigationCard
          icon={LocalLibrary}
          type="vertical"
          title="Lender Resources"
          description="Access lender resources including contacts, rate cards and policy documents."
          onClick={() => navigate('/broker-hub/lender-resources')}
          sx={{ height: '100%' }}
        />
        <NavigationCard
          icon={CollectionsBookmark}
          type="vertical"
          title="Broker Resources"
          description="Access broker resources including compliance, commision schedules and invoicing information."
          onClick={() => navigate('/broker-hub/broker-resources')}
          sx={{ height: '100%' }}
        />
      </LayoutGrid>
    </PageContainer>
  );
};
