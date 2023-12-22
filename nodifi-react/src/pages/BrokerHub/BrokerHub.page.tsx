import { NavigationCard, PageContainer, PageTitle } from '@/components';
import { Star } from '@mui/icons-material';
import { Stack } from '@mui/material';
import { useNavigate } from 'react-router-dom';

export const BrokerHubPage = () => {
  const navigate = useNavigate();

  return (
    <PageContainer>
      <PageTitle title="Broker Hub" />

      <Stack direction="row" spacing={2} useFlexGap flexWrap="wrap">
        <NavigationCard
          id={'assetFinanceLink'}
          icon={Star}
          type="vertical"
          title="LMG Asset Finance Knowledge"
          description="Search and filter through lender policies for consumer and commercial asset finance."
          sx={{ width: { xs: '100%', md: '30%' } }}
          onClick={() => navigate('/broker-hub/lmg-asset-finance-knowledge')}
        />
        <NavigationCard
          id={'commercialFinanceLink'}
          icon={Star}
          type="vertical"
          title="LMG Commercial Finance Knowledge"
          description="Search and filter through lender policies for commercial finance."
          sx={{ width: { xs: '100%', md: '30%' } }}
          onClick={() => navigate('/broker-hub/lmg-commercial-finance-knowledge')}
        />
        <NavigationCard
          icon={Star}
          type="vertical"
          title="Lender Resources"
          description="Access lender resources including contacts, rate cards and policy documents."
          sx={{ width: { xs: '100%', md: '30%' } }}
          onClick={() => navigate('/broker-hub/lender-resources')}
        />
        <NavigationCard
          icon={Star}
          type="vertical"
          title="Broker Resources"
          description="Access broker resources including compliance, commision schedules and invoicing information."
          sx={{ width: { xs: '100%', md: '30%' } }}
          onClick={() => navigate('/broker-hub/broker-resources')}
        />
      </Stack>
    </PageContainer>
  );
};
