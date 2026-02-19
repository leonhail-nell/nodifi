import Add from '@mui/icons-material/Add';
import { Button } from '@mui/material';
import { FeasibilityTable, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { Link } from 'react-router';

const Feasibility = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          title="Feasibility"
          endAdornment={
            <Link to={'../commercial/feasibility/tools'}>
              <Button variant={'contained'} startIcon={<Add />}>
                Tool
              </Button>
            </Link>
          }
        />
      </PageHeader>
      <PageContent>
        <FeasibilityTable />
      </PageContent>
    </PageContainer>
  );
};

export default Feasibility;
