import { Typography } from '@mui/material';
import {
  OpportunitySummaryContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  useOpportunitySummary,
  useValidatedParams,
} from '@nodifi/ui';

const OpportunitySummary = () => {
  const { application } = useValidatedParams('application');
  const { data, isLoading } = useOpportunitySummary({ application });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader sx={{ my: 2 }}>
        <Typography variant={'h4'}>Opportunity Summary</Typography>
      </PageHeader>

      <PageContent>{data && <OpportunitySummaryContent application={application} summary={data} />}</PageContent>
    </PageContainer>
  );
};

export default OpportunitySummary;
