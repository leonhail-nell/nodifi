import { useAuth } from '@nodifi/auth';
import { createThemePalette } from '@nodifi/utils';
import { ReactNode, useMemo } from 'react';
import { mycrmPalette, salesforcePalette } from '.';
import { PageLoader } from '../components';
import { NodifiIntegrations } from '../constants';
import { useEmbed, useGroupTheme, usePortalTheme } from '../hooks';
import { ThemeProvider } from './ThemeProvider';

type BrandThemeProviderProps = {
  resolveFromPortal?: boolean;
  children: ReactNode;
};

export const BrandThemeProvider = ({ resolveFromPortal = false, children }: BrandThemeProviderProps) => {
  const { authenticated } = useAuth();
  const { embed, isContext } = useEmbed();
  const { data: portalTheme, isInitialLoading: isPortalThemeLoading } = usePortalTheme(resolveFromPortal);
  const { data: groupTheme, isInitialLoading: isGroupThemeLoading } = useGroupTheme(
    !resolveFromPortal && authenticated
  );

  const paletteOverride = useMemo(() => {
    if (isContext(NodifiIntegrations.mycrm)) {
      return mycrmPalette['light'];
    }

    if (isContext(NodifiIntegrations.salesforce)) {
      return salesforcePalette['light'];
    }
  }, [isContext]);

  const isThemeLoading = useMemo(
    () => isPortalThemeLoading || isGroupThemeLoading,
    [isPortalThemeLoading, isGroupThemeLoading]
  );

  const brandTheme = useMemo(
    () =>
      createThemePalette({
        theme: portalTheme || groupTheme,
        paletteOverride,
      }),
    [groupTheme, portalTheme, paletteOverride]
  );

  if (!embed && isThemeLoading) {
    return <PageLoader isLoading />;
  }

  return <ThemeProvider paletteOverride={brandTheme}>{children}</ThemeProvider>;
};
