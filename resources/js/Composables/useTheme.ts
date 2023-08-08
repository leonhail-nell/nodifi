import useSharedData from '@/Composables/useSharedData';
import Color from '@/Services/color';
import type { LogoType } from '@/Services/logo';
import { isLogo } from '@/Services/logo';

import { ref } from 'vue';

export default function () {
  const { tenant, user } = useSharedData();
  const fallbackLogo = ref<LogoType>(isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi');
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
