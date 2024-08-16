import { Stack } from '@mui/material';
import { ReactElement } from 'react';
import { Outlet } from 'react-router-dom';

export const EnablementLayout = (): ReactElement => {
  return (
    <Stack direction="column" height={'100%'}>
      {/* TODO: Implement enablement header elements. */}

      <Stack sx={{ flexGrow: 1, overflow: 'auto' }}>
        <Outlet />
      </Stack>
    </Stack>
  );
};
