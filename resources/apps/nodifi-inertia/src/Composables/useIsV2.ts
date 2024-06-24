import { router } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';

export function useIsV2() {
  const isV2 = ref(window.location.pathname.includes('v2'));

  const updateIsV2 = () => {
    isV2.value = window.location.pathname.includes('v2');
  };

  onMounted(() => {
    router.on('success', updateIsV2);
  });

  onUnmounted(() => {
    router.on('success', updateIsV2);
  });

  return { isV2 };
}
