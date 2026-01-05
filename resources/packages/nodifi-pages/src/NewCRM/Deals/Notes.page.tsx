import Add from '@mui/icons-material/Add';
import { Button } from '@mui/material';
import { NotesList, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Notes = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <PageTitle
          title={'Notes'}
          endAdornment={
            <Button variant={'light'} color={'primary'} startIcon={<Add fontSize={'small'} />}>
              Note
            </Button>
          }
        />
      </PageHeader>
      <PageContent>
        <NotesList />
      </PageContent>
    </PageContainer>
  );
};

export default Notes;
