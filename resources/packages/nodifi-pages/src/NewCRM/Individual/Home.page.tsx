import CakeOutlined from '@mui/icons-material/CakeOutlined';
import { Alert, Stack, Typography } from '@mui/material';
import {
  IndividualApplicationsTable,
  IndividualLoansTable,
  IndividualRelatedApplicationsTable,
  NewCrmHeading,
  NewCrmInsights,
  NewCrmPersonalDetails,
  NewCrmTabs,
  PageContainer,
  PageContent,
  PageHeader,
  SoleTraderBusinessDetails,
} from '@nodifi/ui';

const Home = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <NewCrmTabs />
        </Stack>
        <Stack spacing={1}>
          <Alert severity="warning">
            <Typography variant="body2">This user is currently archived, to un-archive edit their details.</Typography>
          </Alert>
          <Alert severity="info" icon={<CakeOutlined />}>
            <Typography variant="body2">Judy's 46th birthday is in 13 days, on the 23rd of March.</Typography>
          </Alert>
        </Stack>
        <NewCrmInsights />
        <NewCrmPersonalDetails />
        <SoleTraderBusinessDetails />
        <IndividualApplicationsTable />
        <IndividualLoansTable />
        <IndividualRelatedApplicationsTable />
      </PageContent>
    </PageContainer>
  );
};

export default Home;
