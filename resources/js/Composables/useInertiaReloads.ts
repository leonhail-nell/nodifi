import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

export default function useInertiaReloads<T>(
  defaultData: T
): (only: string[], data: Partial<T>, after?: () => void) => void {
  const reloadData = ref<Partial<T>>(defaultData);

  const reload = (only: string[], data: Partial<T>, after: () => void = () => {}) => {
    reloadData.value = {
      ...defaultData,
      ...data,
    };

    router.reload({
      only,
      data: reloadData.value,
      onFinish: after,
    });
  };

  return reload;
}
