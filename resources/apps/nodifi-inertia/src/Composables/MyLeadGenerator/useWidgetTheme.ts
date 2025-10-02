import Color from '@/Services/color';
import { useWidgetFetch } from '@/Services/widget';
import { onMounted, ref } from 'vue';

export function useWidgetTheme() {
  const isMounting = ref(true);
  const initializeData = ref();

  onMounted(async () => {
    const { data } = await useWidgetFetch('initialize').post().json();

    if (data) {
      const widgetData = data.value as App.Data.Widget.InitialData;

      Color.setColorConfig({
        primaryColour: widgetData.group.primaryColour ?? widgetData.tenant.theme.primaryColour,
        secondaryColour: widgetData.group.secondaryColour ?? widgetData.tenant.theme.secondaryColour,
        tertiaryColour: widgetData.group.tertiaryColour ?? widgetData.tenant.theme.tertiaryColour,
        sidebarColour: widgetData.group.sidebarColour ?? widgetData.tenant.theme.sidebarColour,
        sidebarTextColour: widgetData.group.sidebarTextColour ?? widgetData.tenant.theme.sidebarTextColour,
      });

      isMounting.value = false;
      initializeData.value = data.value;
    }
  });

  return { isMounting, initializeData };
}
