import { Stack } from '@mui/material';
import { ReactElement } from 'react';
import { Outlet } from 'react-router-dom';

export const CreditPaperLayout = (): ReactElement => {
  return (
    <Stack height={'100%'}>
      <Outlet />
    </Stack>
  );
};
export default CreditPaperLayout;
