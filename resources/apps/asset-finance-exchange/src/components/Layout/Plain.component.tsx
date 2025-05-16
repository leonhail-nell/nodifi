import { CssBaseline, Stack } from '@mui/material';
import { Outlet } from 'react-router-dom';

export const PlainLayout = () => {
  return (
    <>
      <CssBaseline />

      <Stack direction={'column'} sx={{ display: 'flex', minHeight: '100vh', width: '100%' }}>
        <Stack direction={'row'} flexGrow={1}>
          <Stack spacing={2} sx={{ flexGrow: 1 }}>
            <Outlet />
          </Stack>
        </Stack>
      </Stack>
    </>
  );
};
