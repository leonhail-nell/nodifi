import { useSharedData } from '@/Composables';
import Color from '@/Services/color';
import { type LogoType } from '@/Services/logo';
import { getFallbackLogo } from '@/Services/tenant';

import { ref } from 'vue';

export function useTheme() {
  const { tenant, user } = useSharedData();
  const fallbackLogo = ref<LogoType>(getFallbackLogo(tenant));
  const logoUrl = ref<string | null>(null);

  function setColours() {
    const { user } = useSharedData();
    if (user.defaultGroup?.primaryColour && user.defaultGroup?.secondaryColour && user.defaultGroup?.tertiaryColour) {
      Color.setColorConfig({
        primaryColour: user.defaultGroup.primaryColour,
        secondaryColour: user.defaultGroup.secondaryColour,
        tertiaryColour: user.defaultGroup.tertiaryColour,
      });
    } else {
      Color.setColorConfig({
        primaryColour: tenant.theme.primaryColour,
        secondaryColour: tenant.theme.secondaryColour,
        tertiaryColour: tenant.theme.tertiaryColour,
      });
    }
  }

  function getTenantColours(): Pick<App.Data.ThemeData, 'primaryColour' | 'secondaryColour' | 'tertiaryColour'> {
    return {
      primaryColour: tenant.theme.primaryColour,
      secondaryColour: tenant.theme.secondaryColour,
      tertiaryColour: tenant.theme.tertiaryColour,
    };
  }

  if (user.defaultGroup?.logoUrl) {
    logoUrl.value = user.defaultGroup.logoUrl;
  }

  return {
    fallbackLogo,
    logoUrl,
    getTenantColours,
    setColours,
  };
}
