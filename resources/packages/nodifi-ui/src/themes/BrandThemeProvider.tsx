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
        logos: {
          small: {
            light: data.branding.logos.small.light ?? `${import.meta.env.VITE_S3_URL}/img/defaults/nodifi-app-icon.png`,
            dark: data.branding.logos.small.light ?? `${import.meta.env.VITE_S3_URL}/img/defaults/nodifi-app-icon.png`,
          },
          large: {
            light:
              data.branding.logos.large.light ??
              data.branding.logos.crmLogo ??
              `${import.meta.env.VITE_S3_URL}/img/defaults/nodifi-logo-light.svg`,
            dark:
              data.branding.logos.large.dark ??
              data.branding.logos.crmLogo ??
              `${import.meta.env.VITE_S3_URL}/img/defaults/nodifi-logo-dark.svg`,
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
