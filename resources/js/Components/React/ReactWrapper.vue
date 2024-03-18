<script setup lang="ts">
import { useSharedData } from '@/Composables';
import { RenderWrapper, UnmountWrapper, type ReactWrapperRoot, type ReactWrapperType } from 'nodifi-react';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps<{
  component: ReactWrapperType;
  token?: string;
  data?: object;
  router?: boolean;
}>();

const { tenant } = useSharedData();

const reactRoot = ref<Element | null>(null);
const reactRef = ref<ReactWrapperRoot | null>(null);

onMounted(() => {
  reactRef.value = RenderWrapper(props.component, {
    baseUrl: `${tenant.nodifiDataUrl}/api/v2`,
    token: props.token ?? '',
    data: props.data,
    root: reactRoot.value,
    router: props.router,
  });
});

onBeforeUnmount(() => {
  UnmountWrapper(reactRef.value);
});
</script>

<template>
  <div ref="reactRoot" class="flex h-full w-full flex-col"></div>
</template>
