import { EnumsBrandLogoPreference, ThemeLogo, TypeOfEnumsBrandLogoPreference } from '@nodifi/types';

interface GetThemeLogo {
  logos?: ThemeLogo;
  size: 'small' | 'large';
  preference: TypeOfEnumsBrandLogoPreference;
}

export const getThemeLogo = ({ logos, size, preference }: GetThemeLogo): string | null => {
  if (!logos) return null;

  switch (preference) {
    case EnumsBrandLogoPreference.Dark:
      return logos[size].dark;
    case EnumsBrandLogoPreference.Light:
      return logos[size].light;
    default:
      return logos.crmLogo ?? null;
  }
};
