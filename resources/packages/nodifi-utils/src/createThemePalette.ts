import { PaletteOverride } from '@nodifi/types';
import { getColorSwatches } from './getColorSwatches';

interface CreateThemePalette {
  theme?: App.AccountSettings.Group.Http.Responses.GroupThemeData;
  paletteOverride?: PaletteOverride;
}

export const createThemePalette = ({ theme, paletteOverride }: CreateThemePalette) => {
  if (!theme) return undefined;

  return {
    primary: getColorSwatches(theme.primary),
    secondary: getColorSwatches(theme.secondary),
    tertiary: getColorSwatches(theme.tertiary),
    sidebar: {
      main: theme.sidebar.main,
      contrast: theme.sidebar.contrast,
      contrastText: theme.sidebar.contrastText,
      logoPreference: theme.sidebar.logoPreference,
    },
    branding: {
      introducerPortalHeroImage: theme.branding.introducerPortalHeroImage ?? '/assets/img/login-image.jpg',
      logos: {
        small: {
          light: theme.branding.logos.small.light ?? '',
          dark: theme.branding.logos.small.dark ?? '',
        },
        large: {
          light: theme.branding.logos.large.light ?? theme.branding.logos.crmLogo ?? '',
          dark: theme.branding.logos.large.dark ?? theme.branding.logos.crmLogo ?? '',
        },
        crmLogo: theme.branding.logos.crmLogo ?? '',
      },
    },
    ...(paletteOverride && paletteOverride),
  };
};
