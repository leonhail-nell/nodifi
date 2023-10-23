<script setup lang="tsx">
import { useSharedData } from '@/Composables';
import { NodifiClient, withBaseProviders } from 'nodifi-react';
import { createElement, type FC, type ReactElement } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps<{
  component: FC<ReactElement>;
  token?: string;
}>();

const { tenant } = useSharedData();

const reactWrapper = ref<Element | null>(null);
const root = ref<Root | null>(null);

onMounted(() => {
  if (reactWrapper.value) {
    const client = new NodifiClient(`${tenant.nodifiDataUrl}/api/v1/`, props.token ?? '');

    root.value = createRoot(reactWrapper.value);
    root.value.render(createElement(withBaseProviders(props.component, client)));
  }
});

onBeforeUnmount(() => {
  if (root.value) {
    root.value.unmount();
  }
});
</script>

<template>
  <div ref="reactWrapper" class="h-full w-full"></div>
</template>
