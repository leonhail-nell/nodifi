import { router } from '@inertiajs/vue3';
import { useUrlSearchParams } from '@vueuse/core';
import { toPairs } from 'lodash';
import { Ref, UnwrapRef, ref } from 'vue';

export default function useInertiaReloads<T extends object>(
  defaultData: T
): { reload: (only: string[], data: Partial<T>, after?: () => void) => void; data: Ref<UnwrapRef<T>> } {
  const reloadData = ref<T>(defaultData);
  const currentData = ref<T>(defaultData);
  const params = ref(useUrlSearchParams('history'));

  const parseParams = (): void => {
    currentData.value = { ...defaultData };
    toPairs(params.value).forEach(([key, value]) => {
      currentData.value[key] = value;
    });
  };

  parseParams();

  const reload = (only: string[], data: Partial<T>, after?: () => void) => {
    reloadData.value = {
      ...defaultData,
      ...data,
    };

    router.reload({
      only: [...only, 'notification'],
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
