import type { InertiaPage } from '@/Composables/types';
import { usePage } from '@inertiajs/vue3';

export default function () {
  return usePage<InertiaPage>().props;
}
