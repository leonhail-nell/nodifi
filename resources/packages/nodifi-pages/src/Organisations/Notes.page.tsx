import Add from '@mui/icons-material/Add';
import { Button } from '@mui/material';
import {
  NotesTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetOrganisationNotes,
  useValidatedParams,
} from '@nodifi/ui';

const Notes = () => {
  const { organisation } = useValidatedParams(['organisation']);
  const {
    items: notes,
    fetchNextPage,
    hasNextPage,
    isFetchingNextPage,
    isLoading,
    isError,
  } = useGetOrganisationNotes(organisation);

  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          title={'Notes'}
          endAdornment={
            <Button variant={'light'} color={'primary'} startIcon={<Add fontSize={'small'} />}>
              Note
            </Button>
          }
        />
      </PageHeader>
      <PageContent spacing={2}>
        <NotesTable
          notes={notes}
          fetchNextPage={fetchNextPage}
          hasNextPage={hasNextPage}
          isFetchingNextPage={isFetchingNextPage}
          isLoading={isLoading}
          isError={isError}
        />
      </PageContent>
    </PageContainer>
  );
};

export default Notes;
