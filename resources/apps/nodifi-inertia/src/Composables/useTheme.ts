import { useSharedData } from '@/Composables';
import Color from '@/Services/color';
import { type LogoType } from '@/Services/logo';
import { getFallbackLogo } from '@/Services/tenant';

import { ref } from 'vue';

export function useTheme() {
  const { tenant, user, afx } = useSharedData();
  const fallbackLogo = ref<LogoType>(getFallbackLogo(tenant));
  const logoUrl = ref<string | null>(null);

  function setColours() {
    if (afx) {
      return Color.setColorConfig({
        primaryColour: '#52BC77',
        secondaryColour: '#072221',
        tertiaryColour: '#A2D5AE',
        sidebarColour: '#072221',
        sidebarTextColour: '#072221',
        buttonColour: '#072221',
        buttonTextColour: '#52BC77',
      });
    }

    if (
      user.defaultGroup?.primaryColour &&
      user.defaultGroup?.secondaryColour &&
      user.defaultGroup?.tertiaryColour &&
      user.defaultGroup?.sidebarColour &&
      user.defaultGroup?.sidebarTextColour
    ) {
      Color.setColorConfig({
        primaryColour: user.defaultGroup.primaryColour,
        secondaryColour: user.defaultGroup.secondaryColour,
        tertiaryColour: user.defaultGroup.tertiaryColour,
        sidebarColour: user.defaultGroup.sidebarColour,
        sidebarTextColour: user.defaultGroup.sidebarTextColour,
      });
    } else {
      Color.setColorConfig({
        primaryColour: tenant.theme.primaryColour,
        secondaryColour: tenant.theme.secondaryColour,
        tertiaryColour: tenant.theme.tertiaryColour,
        sidebarColour: tenant.theme.sidebarColour,
        sidebarTextColour: tenant.theme.sidebarTextColour,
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
