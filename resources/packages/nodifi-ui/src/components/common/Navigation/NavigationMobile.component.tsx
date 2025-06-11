import ChevronLeft from '@mui/icons-material/ChevronLeft';
import { AppBar, Box, Button, Toolbar } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';
import { LenderResultsLogo } from '../../../constants';

interface NavigationMobileProps extends ComponentPropsWithoutRef<typeof AppBar> {
  onClick?: () => void;
}

export const NavigationMobile = ({ onClick, sx, ...rest }: NavigationMobileProps) => {
  return (
    <AppBar
      position="sticky"
      sx={{
        ...sx,
        top: 0,
        zIndex: 10,
        background: 'white',
      }}
      {...rest}
    >
      <Toolbar disableGutters sx={{ paddingX: 1, minHeight: '40px !important', maxHeight: '40px !important' }}>
        {onClick && (
          <Button variant="text" startIcon={<ChevronLeft />} onClick={onClick}>
            Back
          </Button>
        )}

        <Box
          paddingTop={0.5}
          height={32}
          maxWidth={128}
          component={'img'}
          src={LenderResultsLogo.lmgaf}
          marginLeft={'auto'}
        ></Box>
      </Toolbar>
    </AppBar>
  );
};
