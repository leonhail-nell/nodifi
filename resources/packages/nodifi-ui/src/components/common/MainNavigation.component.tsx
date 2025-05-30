import { SvgIcon, useMediaQuery } from '@mui/material';
import { useCallback } from 'react';
import { DesktopNavigation } from './DesktopNavigation.component';
import { MobileNavigation } from './MobileNavigation.component';

export interface MainNavigationProps {
  logos: {
    small: { light: string; dark: string };
    large: { light: string; dark: string };
  };
  pattern?: string;
  items: {
    route: string;
    label: string;
    icon: typeof SvgIcon;
  }[];
  onLogout: () => void;
}

export const MainNavigation = ({ logos, pattern, items, onLogout }: MainNavigationProps) => {
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  const handleOnLogout = useCallback(() => onLogout(), [onLogout]);

  return isMobile ? (
    <MobileNavigation logos={logos} pattern={pattern} items={items} onLogout={handleOnLogout} />
  ) : (
    <DesktopNavigation logos={logos} pattern={pattern} items={items} onLogout={handleOnLogout} />
  );
};
