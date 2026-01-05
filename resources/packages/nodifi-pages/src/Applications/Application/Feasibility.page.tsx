import Add from '@mui/icons-material/Add';
import { Button, Stack } from '@mui/material';
import { FeasibilityTable, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { Link } from 'react-router';

const Feasibility = () => {
  return (
    <Stack>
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
    </Stack>
  );
};

export default Feasibility;
