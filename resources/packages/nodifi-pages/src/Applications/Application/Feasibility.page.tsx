import Add from '@mui/icons-material/Add';
import { Button, Stack } from '@mui/material';
import { FeasibilityTable, PageContentActions } from '@nodifi/ui';
import { Link } from 'react-router-dom';

const Feasibility = () => {
  return (
    <Stack spacing={2}>
      <PageContentActions marginTop={2}>
        <Link to={'../commercial/feasibility/tools'}>
          <Button variant={'contained'} startIcon={<Add />}>
            Tool
          </Button>
        </Link>
      </PageContentActions>

      <FeasibilityTable />
    </Stack>
  );
};

export default Feasibility;
