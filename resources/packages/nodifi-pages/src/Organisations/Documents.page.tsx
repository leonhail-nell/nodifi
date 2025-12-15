import { Stack } from '@mui/material';
import {
  NewCrmHeading,
  OrganisationDocuments,
  OrganisationTabs,
  PageContainer,
  PageContent,
  PageHeader,
} from '@nodifi/ui';

const Documents = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <OrganisationTabs />
        </Stack>
        <OrganisationDocuments />
      </PageContent>
    </PageContainer>
  );
};

export default Documents;
