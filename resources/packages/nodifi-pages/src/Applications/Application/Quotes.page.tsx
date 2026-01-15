import Add from '@mui/icons-material/Add';
import { Button } from '@mui/material';
import { ApplicationQuotesTable, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useNavigate } from 'react-router';

const Quotes = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          title={'Quotes'}
          endAdornment={
            <Button
              data-testid={'AddApplicationQuotes'}
              variant="contained"
              color="primary"
              startIcon={<Add />}
              onClick={() => navigate('./new')}
            >
              Quote
            </Button>
          }
        />
      </PageHeader>
      <PageContent>
        <ApplicationQuotesTable />
      </PageContent>
    </PageContainer>
  );
};

export default Quotes;
