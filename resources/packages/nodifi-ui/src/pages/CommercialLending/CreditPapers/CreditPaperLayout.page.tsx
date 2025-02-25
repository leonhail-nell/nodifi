import { CreditPaperTabs } from '@/components';
import { Stack } from '@mui/material';
import { ReactElement } from 'react';
import { Outlet } from 'react-router-dom';

export const CreditPaperLayout = (): ReactElement => {
  return (
    <Stack height={'100%'}>
      <Stack
        direction="row"
        justifyContent="space-between"
        sx={{ borderBottom: 1, borderColor: 'divider', backgroundColor: 'white' }}
      >
        <CreditPaperTabs />
      </Stack>

      <Outlet />
    </Stack>
  );
};
