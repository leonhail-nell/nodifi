import { PageContainer } from '@/components';
import { Add } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export interface NoPrimaryEntityProps {
  priorToDescription?: string;
}

export const NoPrimaryEntity = ({ priorToDescription }: NoPrimaryEntityProps) => {
  return (
    <PageContainer size="sm">
      <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350}>
          <Stack alignItems={'center'} spacing={2}>
            <Typography variant="h2">No Primary Entity Set</Typography>
            <Typography variant="body1" maxWidth={280} textAlign={'center'}>
              Please add a primary entity prior to {priorToDescription}.
            </Typography>
            <Link to="../../enquiry">
              <Button variant="contained" startIcon={<Add />} sx={{ maxWidth: 180 }}>
                Primary Entity
              </Button>
            </Link>
          </Stack>
        </Stack>
      </Stack>
    </PageContainer>
  );
};
