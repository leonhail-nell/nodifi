import { Typography } from '@mui/material';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  SummaryContent,
  useDealSummary,
  useValidatedParams,
} from '@nodifi/ui';

const DealSummary = () => {
  const { application } = useValidatedParams('application');
  const { data: summary, isLoading } = useDealSummary({ application });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader sx={{ my: 2 }}>
        <Typography variant={'h4'}>Deal Summary</Typography>
      </PageHeader>

      <PageContent>
        <SummaryContent summary={summary} application={application} />
      </PageContent>
    </PageContainer>
  );
};

export default DealSummary;
