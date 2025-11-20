import { Stack, Typography } from '@mui/material';
import { NewCrmHeading, NewCrmTabs, PageContainer, PageContent, PageHeader } from '@nodifi/ui';

const Documents = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <NewCrmTabs />
        </Stack>
        <Typography variant="body2">Documents</Typography>
      </PageContent>
    </PageContainer>
  );
};

export default Documents;
