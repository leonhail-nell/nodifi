import { useMediaQuery } from '@mui/material';
import { NavigationBack as NodifiNavigationBack } from '@nodifi/ui';

export const NavigationBack = (props: React.ComponentProps<typeof NodifiNavigationBack>) => {
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  return <NodifiNavigationBack {...props} hide={isMobile} />;
};
