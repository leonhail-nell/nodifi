import { Stack, Typography } from '@mui/material';
import { IndividualMarketingList, NewCrmHeading, NewCrmTabs, PageContainer, PageContent, PageHeader } from '@nodifi/ui';

const Marketing = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <NewCrmTabs />
        </Stack>
        <Typography variant={'h2'}>Attribution Records</Typography>
        <IndividualMarketingList />
      </PageContent>
    </PageContainer>
  );
};

export default Marketing;
