import { Typography } from '@mui/material';
import { OpportunitySummaryContent, PageContainer, PageContent, PageHeader } from '@nodifi/ui';

const OpportunitySummary = () => {
  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader sx={{ my: 2 }}>
        <Typography variant={'h4'}>Opportunity Summary</Typography>
      </PageHeader>

      <PageContent>
        <OpportunitySummaryContent />
      </PageContent>
    </PageContainer>
  );
};

export default OpportunitySummary;
