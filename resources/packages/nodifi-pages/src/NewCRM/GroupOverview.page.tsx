import { Stack } from '@mui/material';
import { GroupOverviewContent, GroupTabs, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const data = {
  id: '1',
  name: 'Wine Brothers Consortium',
  overview:
    "The Wine Brothers Consortium is a group of companies united by the shared ownership of the Thompson and Riddler families. Each company within the consortium operates independently, they are all linked through to this group. The consortium's primary focus is on the production and distribution of wine, with a strong emphasis on high-quality and premium products.",
  numberOfEnquiries: 71,
  totalLending: {
    value: '',
    currency: '$ 1,672,864',
  },
  totalCommission: {
    value: '',
    currency: '$ 1,672,864',
  },
  activeLoans: 23,
  applications: [],
  loans: [],
};

const GroupOverview = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle title={data.name} subtitle={'Group'} />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <GroupTabs />
        </Stack>
        <GroupOverviewContent data={data} />
      </PageContent>
    </PageContainer>
  );
};

export default GroupOverview;
