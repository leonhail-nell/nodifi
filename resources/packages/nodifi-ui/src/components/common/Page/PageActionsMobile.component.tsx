import ChevronRight from '@mui/icons-material/ChevronRight';
import { AppBar, Button, ButtonProps, Toolbar } from '@mui/material';
import { memo } from 'react';

interface PageActionsMobileProps {
  type?: 'save' | 'next';
  onClick?: () => void;
}

export const PageActionsMobile = ({ type = 'next', onClick }: PageActionsMobileProps) => {
  const NextButton = memo((props: Exclude<ButtonProps, 'sx' | 'fullWidth' | 'variant' | 'startIcon'>) => (
    <Button fullWidth variant="text" startIcon={<ChevronRight />} sx={{ justifyContent: 'right' }} {...props}>
      Next
    </Button>
  ));

  const SaveChangesButton = memo((props: Exclude<ButtonProps, 'variant' | 'fullWidth'>) => (
    <Button fullWidth variant="text" {...props}>
      Save Changes
    </Button>
  ));

  return (
    <AppBar
      position="sticky"
      sx={(theme) => ({
        top: 'auto',
        bottom: 0,
        zIndex: 5,
        background: theme.palette.background.paper,
        boxShadow: theme.shadows[4],
      })}
    >
      <Toolbar
        disableGutters
        sx={(theme) => ({
          paddingX: 2,
          paddingY: 1,
          justifyContent: 'center',
          minHeight: `${theme.spacing(7)} !important`,
        })}
      >
        {type === 'next' ? <NextButton onClick={onClick} /> : <SaveChangesButton onClick={onClick} />}
      </Toolbar>
    </AppBar>
  );
};
