import { getColorSwatches, PageLoader } from '@nodifi/ui';
import { ThemeProvider } from '@nodifi/ui/src/themes';
import { useQuery } from '@tanstack/react-query';
import { ReactNode, useMemo } from 'react';

type BrandThemeProviderProps = {
  children: ReactNode;
};

const mockPartnerPortalThemeResponse: App.AccountSettings.Group.Http.Responses.GroupThemeData = {
  branding: {
    logos: {
      small: {
        light: `${import.meta.env.VITE_S3_URL}/img/ultimo-finance-mini.svg`,
        dark: `${import.meta.env.VITE_S3_URL}/img/ultimo-finance-mini.svg`,
      },
      large: {
        light: `${import.meta.env.VITE_S3_URL}/img/ultimo-finance-logo-light.svg`,
        dark: `${import.meta.env.VITE_S3_URL}/img/ultimo-finance-logo-dark.svg`,
      },
      crmLogo: '',
    },
  },
  sidebar: {
    main: '#3b2b5e',
    contrast: '#ffffff',
    contrastText: '#ffffff',
    logoPreference: 'light',
  },
  primary: '#3b2b5e',
  secondary: '#cd1d57',
  tertiary: '#f9a36d',
};

export const BrandThemeProvider = ({ children }: BrandThemeProviderProps) => {
  const { data, isLoading } = useQuery<App.AccountSettings.Group.Http.Responses.GroupThemeData>({
    queryKey: ['branding'],
    queryFn: () =>
      new Promise((resolve) => setTimeout(() => resolve(mockPartnerPortalThemeResponse), Math.random() * 2000 + 1000)),
  });

  const testOverride = useMemo(() => {
    if (!data) return undefined;

    return {
      primary: getColorSwatches(data.primary),
      secondary: getColorSwatches(data.secondary),
      tertiary: getColorSwatches(data.tertiary),
      sidebar: {
        main: data.sidebar.main,
        contrast: data.sidebar.contrast,
        contrastText: data.sidebar.contrastText,
      },
      branding: {
        logos: {
          small: {
            light: data.branding.logos.small.light ?? '',
            dark: data.branding.logos.small.light ?? '',
          },
          large: {
            light: data.branding.logos.large.light ?? '',
            dark: data.branding.logos.large.dark ?? '',
          },
          crmLogo: data.branding.logos.crmLogo ?? '',
        },
      },
    };
  }, [data]);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return <ThemeProvider paletteOverride={testOverride}>{children}</ThemeProvider>;
};
