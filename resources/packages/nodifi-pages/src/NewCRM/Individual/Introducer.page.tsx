import { Stack } from '@mui/material';
import {
  IndividualIntroducerContent,
  NewCrmHeading,
  NewCrmTabs,
  PageContainer,
  PageContent,
  PageHeader,
} from '@nodifi/ui';

const Introducer = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <NewCrmTabs />
        </Stack>
        <IndividualIntroducerContent />
      </PageContent>
    </PageContainer>
  );
};

export default Introducer;
