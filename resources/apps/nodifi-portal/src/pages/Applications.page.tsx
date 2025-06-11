import { Typography } from '@mui/material';
import { PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const ApplicationsPage = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Applications'} />
      </PageHeader>
      <PageContent>
        <Typography variant="body1">Applications page content goes here.</Typography>
      </PageContent>
    </PageContainer>
  );
};

export default ApplicationsPage;
