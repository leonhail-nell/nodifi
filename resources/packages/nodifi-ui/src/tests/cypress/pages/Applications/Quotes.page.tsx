import Add from '@mui/icons-material/Add';
import { Button } from '@mui/material';
import { useNavigate } from 'react-router-dom';
import { ApplicationQuotesTable, PageContainer, PageContent, PageContentActions } from '../../../../components';

export const Quotes = () => {
  const navigate = useNavigate();

  return (
    <PageContainer>
      <PageContent spacing={2} marginY={2}>
        <PageContentActions>
          <Button
            data-testid={'AddApplicationQuotes'}
            variant="contained"
            color="primary"
            startIcon={<Add />}
            onClick={() => navigate('./new')}
          >
            Quote
          </Button>
        </PageContentActions>
        <ApplicationQuotesTable />
      </PageContent>
    </PageContainer>
  );
};
export default Quotes;
