import { Typography } from '@mui/material';
import { PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Audit = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Audit'} />
      </PageHeader>
      <PageContent spacing={2}>
        <Typography variant="body2">Audit</Typography>
      </PageContent>
    </PageContainer>
  );
};

export default Audit;
