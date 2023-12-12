import { NavigationCard } from '@/components';
import { Star } from '@mui/icons-material';
import { Container, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export const BrokerHubPage = () => {
  return (
    <Container>
      <Stack direction="column" spacing={1}>
        <Typography variant="h1" sx={{ fontWeight: 700, letterSpacing: -1.5 }}>
          Broker Hub
        </Typography>

        <Stack direction="row" spacing={2} useFlexGap flexWrap="wrap">
          <Link id="assetFinanceLink" to={'/broker-hub/lmg-asset-finance-knowledge'}>
            <NavigationCard
              icon={Star}
              type="vertical"
              title="LMG Asset Finance Knowledge"
              description="Search and filter through lender policies for consumer and commercial asset finance."
              sx={{ maxWidth: 350 }}
            />
          </Link>
          <Link id="commercialFinanceLink" to={'/broker-hub/lmg-commercial-finance-knowledge'}>
            <NavigationCard
              icon={Star}
              type="vertical"
              title="LMG Commercial Finance Knowledge"
              description="Search and filter through lender policies for commercial finance."
              sx={{ maxWidth: 350 }}
            />
          </Link>
          <Link to={'/broker-hub/lender-resources'}>
            <NavigationCard
              icon={Star}
              type="vertical"
              title="Lender Resources"
              description="Access lender resources including contacts, rate cards and policy documents."
              sx={{ maxWidth: 350 }}
            />
          </Link>
          <Link to={'/broker-hub/broker-resources'}>
            <NavigationCard
              icon={Star}
              type="vertical"
              title="Broker Resources"
              description="Access broker resources including compliance, commision schedules and invoicing information."
              sx={{ maxWidth: 350 }}
            />
          </Link>
        </Stack>
      </Stack>
    </Container>
  );
};
