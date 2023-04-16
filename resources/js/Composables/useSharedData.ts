import { InertiaPage } from '@/Composables/types';
import { usePage } from '@inertiajs/vue3';

export default function () {
    const props = usePage<InertiaPage>().props;

    return {
        tenant: props.tenant.data,
        user: props.user?.data,
    };
}
