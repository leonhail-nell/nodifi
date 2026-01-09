import { Typography } from '@mui/material';
import { IndividualMarketingList, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Marketing = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Marketing'} />
      </PageHeader>
      <PageContent spacing={2}>
        <Typography variant={'h2'}>Attribution Records</Typography>
        <IndividualMarketingList />
      </PageContent>
    </PageContainer>
  );
};

export default Marketing;
