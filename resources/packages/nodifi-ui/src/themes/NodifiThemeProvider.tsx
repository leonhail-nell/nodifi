import { useAuth } from '@nodifi/auth';
import { createThemePalette, crmDataFromUser } from '@nodifi/utils';
import { ReactNode, useMemo } from 'react';
import { PageLoader } from '../components';
import { useGroupTheme } from '../hooks';
import { palette as mycrmPalette } from './mycrm/palette';
import { palette as nodifiPalette } from './nodifi/palette';
import { ThemeProvider } from './ThemeProvider';

type NodifiThemeProviderProps = {
  children: ReactNode;
};

export const NodifiThemeProvider = ({ children }: NodifiThemeProviderProps) => {
  const { authenticated, user, isLoading } = useAuth();
  const { isMyCRM, isNodifiCRM, isCRM } = crmDataFromUser(user);
  const { data: groupTheme, isLoading: isGroupThemeLoading } = useGroupTheme(!isCRM && authenticated);

  const paletteOverride = useMemo(() => {
    if (isMyCRM) {
      return mycrmPalette['light'];
    }

    return nodifiPalette['light'];
  }, [isMyCRM]);

  const brandTheme = useMemo(() => {
    if (!isMyCRM && !isNodifiCRM && groupTheme) {
      const base = createThemePalette({ theme: groupTheme });

      if (base && paletteOverride) {
        return { ...base, ...paletteOverride, branding: base.branding };
      }
    }

    return createThemePalette({
      theme: groupTheme,
      paletteOverride,
    });
  }, [groupTheme, isMyCRM, isNodifiCRM, paletteOverride]);

  if (isGroupThemeLoading || isLoading) {
    return <PageLoader isLoading />;
  }

  return <ThemeProvider paletteOverride={brandTheme}>{children}</ThemeProvider>;
};
