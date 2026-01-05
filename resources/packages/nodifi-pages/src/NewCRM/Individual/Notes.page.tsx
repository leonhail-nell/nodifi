import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { IndividualNotesList, NewCrmHeading, NewCrmTabs, PageContainer, PageContent, PageHeader } from '@nodifi/ui';

const Notes = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack direction="row" justifyContent="space-between" sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <NewCrmTabs />
        </Stack>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant={'h2'}>Notes</Typography>
          <Button variant={'light'} color={'primary'} startIcon={<Add fontSize={'small'} />}>
            Note
          </Button>
        </Stack>
        <IndividualNotesList />
      </PageContent>
    </PageContainer>
  );
};

export default Notes;
