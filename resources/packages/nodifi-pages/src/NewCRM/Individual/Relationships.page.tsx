import { Stack } from '@mui/material';
import {
  IndividualRelationshipsContent,
  NewCrmHeading,
  NewCrmTabs,
  PageContainer,
  PageContent,
  PageHeader,
} from '@nodifi/ui';

const Relationships = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <NewCrmTabs />
        </Stack>
        <IndividualRelationshipsContent />
      </PageContent>
    </PageContainer>
  );
};

export default Relationships;
