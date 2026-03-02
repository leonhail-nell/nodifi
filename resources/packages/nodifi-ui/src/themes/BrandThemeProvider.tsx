import { createThemePalette } from '@nodifi/utils';
import { ReactNode, useMemo } from 'react';
import { PageLoader } from '../components';
import { usePortalTheme } from '../hooks';
import { ThemeProvider } from './ThemeProvider';

type BrandThemeProviderProps = {
  children: ReactNode;
};

export const BrandThemeProvider = ({ children }: BrandThemeProviderProps) => {
  const { data: portalTheme, isLoading } = usePortalTheme();

  const brandTheme = useMemo(() => createThemePalette({ theme: portalTheme }), [portalTheme]);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return <ThemeProvider paletteOverride={brandTheme}>{children}</ThemeProvider>;
};
