import { PageContainer } from '@/components';
import { Add } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export const NoPrimaryBorrower = () => {
  return (
    <PageContainer size="sm">
      <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350} spacing={2}>
          <Typography variant="h2">No Primary Borrower Set</Typography>

          <Stack alignItems={'center'}>
            <Typography variant="body1" maxWidth={280} textAlign={'center'}>
              Please add a primary borrower prior to completing the Discovery.
            </Typography>
          </Stack>

          <Stack alignItems={'center'}>
            <Link to="../../enquiry">
              <Button variant="contained" startIcon={<Add />} sx={{ maxWidth: 180 }}>
                Primary Borrower
              </Button>
            </Link>
          </Stack>
        </Stack>
      </Stack>
    </PageContainer>
  );
};
