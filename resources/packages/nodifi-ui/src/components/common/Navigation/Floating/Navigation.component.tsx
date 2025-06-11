import { useMediaQuery } from '@mui/material';
import { NavigationProps } from '../../../../types/navigation';
import { DesktopNavigation } from './DesktopNavigation.component';
import { MobileNavigation } from './MobileNavigation.component';

export const Navigation = ({ ...rest }: NavigationProps) => {
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  return isMobile ? <MobileNavigation {...rest} /> : <DesktopNavigation {...rest} />;
};
