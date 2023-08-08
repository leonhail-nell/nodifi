import { router } from '@inertiajs/vue3';
import { useUrlSearchParams } from '@vueuse/core';
import { toPairs } from 'lodash';
import type { Ref, UnwrapRef } from 'vue';
import { ref } from 'vue';

export default function useInertiaReloads<T extends Record<string, string | number | undefined>>(
  defaultData: T
): {
  reload: (only: string[], after?: () => void) => void;
  data: Ref<UnwrapRef<T>>;
} {
  const reloadData = ref<T>(defaultData);
  const currentData = ref<T>(defaultData);
  const params = ref(useUrlSearchParams('history'));

  const parseParams = (): void => {
    // Type issue, for more information - https://github.com/vuejs/core/issues/6766
    // eslint-disable-next-line @typescript-eslint/ban-ts-comment
    // @ts-ignore
    currentData.value = { ...defaultData };
    toPairs(params.value).forEach(([key, value]) => {
      // Type issue, for more information - https://github.com/vuejs/core/issues/6766
      // eslint-disable-next-line @typescript-eslint/ban-ts-comment
      // @ts-ignore
      currentData.value[key] = value;
    });
  };

  parseParams();

  const reload = (only: string[], after?: () => void) => {
    reloadData.value = {
      ...defaultData,
      ...currentData.value,
    };

    router.reload({
      only: [...only, 'notification', 'errors'],
      data: reloadData.value,
      onFinish: () => {
        params.value = useUrlSearchParams();
        parseParams();
        if (after) {
          after();
        }
      },
    });
  };

  return {
    reload,
    data: currentData,
  };
}
