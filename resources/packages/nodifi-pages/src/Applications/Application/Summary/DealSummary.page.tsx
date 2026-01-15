import { Typography } from '@mui/material';
import { PageContainer, PageContent, PageHeader, SummaryContent } from '@nodifi/ui';

const DealSummary = () => {
  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader sx={{ my: 2 }}>
        <Typography variant={'h4'}>Deal Summary</Typography>
      </PageHeader>

      <PageContent>
        <SummaryContent />
      </PageContent>
    </PageContainer>
  );
};

export default DealSummary;
