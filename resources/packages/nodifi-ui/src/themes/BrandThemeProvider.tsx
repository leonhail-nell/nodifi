import { clientApi } from '@nodifi/client-api';
import { getColorSwatches, PageLoader } from '@nodifi/ui';
import { ThemeProvider } from '@nodifi/ui/src/themes';
import { useQuery } from '@tanstack/react-query';
import { ReactNode, useMemo } from 'react';

type BrandThemeProviderProps = {
  children: ReactNode;
};

export const BrandThemeProvider = ({ children }: BrandThemeProviderProps) => {
  const { data, isLoading, isError } = useQuery<App.AccountSettings.Group.Http.Responses.GroupThemeData>({
    queryKey: ['introducer-portal', 'theme'],
    queryFn: () => clientApi.get('introducer-portal/theme'),
  });

  const paletteOverride = useMemo(() => {
    if (!data) return undefined;

    return {
      primary: getColorSwatches(data.primary),
      secondary: getColorSwatches(data.secondary),
      tertiary: getColorSwatches(data.tertiary),
      sidebar: {
        main: data.sidebar.main,
        contrast: data.sidebar.contrast,
        contrastText: data.sidebar.contrastText,
        logoPreference: data.sidebar.logoPreference,
      },
      branding: {
        introducerPortalHeroImage: data.branding.introducerPortalHeroImage ?? '/assets/img/login-image.jpg',
        logos: {
          small: {
            light: data.branding.logos.small.light ?? '',
            dark: data.branding.logos.small.light ?? '',
          },
          large: {
            light: data.branding.logos.large.light ?? data.branding.logos.crmLogo ?? '',
            dark: data.branding.logos.large.dark ?? data.branding.logos.crmLogo ?? '',
          },
          crmLogo: data.branding.logos.crmLogo ?? '',
        },
      },
    };
  }, [data]);

  if (isLoading || isError) {
    return <PageLoader isLoading />;
  }

  return <ThemeProvider paletteOverride={paletteOverride}>{children}</ThemeProvider>;
};
