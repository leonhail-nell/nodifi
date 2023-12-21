import { NavigationCard, PageContainer, PageTitle } from '@/components';
import { Star } from '@mui/icons-material';
import { Grid } from '@mui/material';
import { Link } from 'react-router-dom';

export const BrokerHubPage = () => {
  return (
    <PageContainer>
      <PageTitle title="Broker Hub" />
      <Grid container spacing={2}>
        <Grid item xs={6}>
          <Link id="assetFinanceLink" to={'/broker-hub/lmg-asset-finance-knowledge'}>
            <NavigationCard
              sx={{ height: '100%' }}
              icon={Star}
              type="vertical"
              title="LMG Asset Finance Knowledge"
              description="Search and filter through lender policies for consumer and commercial asset finance."
            />
          </Link>
        </Grid>
        <Grid item xs={6}>
          <Link to={'/broker-hub/lmg-commercial-finance-knowledge'}>
            <NavigationCard
              sx={{ height: '100%' }}
              icon={Star}
              type="vertical"
              title="LMG Commercial Finance Knowledge"
              description="Search and filter through lender policies for commercial finance."
            />
          </Link>
        </Grid>
        <Grid item xs={6}>
          <Link to={'/broker-hub/lender-resources'}>
            <NavigationCard
              sx={{ height: '100%' }}
              icon={Star}
              type="vertical"
              title="Lender Resources"
              description="Access lender resources including contacts, rate cards and policy documents."
            />
          </Link>
        </Grid>
        <Grid item xs={6}>
          <Link to={'/broker-hub/broker-resources'}>
            <NavigationCard
              sx={{ height: '100%' }}
              icon={Star}
              type="vertical"
              title="Broker Resources"
              description="Access broker resources including compliance, commision schedules and invoicing information."
            />
          </Link>
        </Grid>
      </Grid>
    </PageContainer>
  );
};
