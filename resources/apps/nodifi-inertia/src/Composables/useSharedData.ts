import type { InertiaPage } from '@/Composables/types';
import { usePage } from '@inertiajs/vue3';

export function useSharedData() {
  return usePage<InertiaPage>().props;
}
