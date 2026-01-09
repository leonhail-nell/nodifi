import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { OrganisationNotesList, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Notes = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Notes'} />
      </PageHeader>
      <PageContent spacing={2}>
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
