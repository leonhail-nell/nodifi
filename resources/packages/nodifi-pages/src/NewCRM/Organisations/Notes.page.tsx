import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import {
  NewCrmHeading,
  OrganisationNotesList,
  OrganisationTabs,
  PageContainer,
  PageContent,
  PageHeader,
} from '@nodifi/ui';

const Notes = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <OrganisationTabs />
        </Stack>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h2'}>Notes</Typography>
          <Button variant={'light'} color={'primary'} startIcon={<Add fontSize={'small'} />}>
            Note
          </Button>
        </Stack>
        <OrganisationNotesList />
      </PageContent>
    </PageContainer>
  );
};

export default Notes;
