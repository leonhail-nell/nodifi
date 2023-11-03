<script setup lang="tsx">
import { useSharedData } from '@/Composables';
import { NodifiClient, withBaseProviders } from 'nodifi-react';
import { createElement, type ComponentType, type ReactElement } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps<{
  component: ReactElement;
  token?: string;
  componentProps?: object;
}>();

const { tenant } = useSharedData();

const reactWrapper = ref<Element | null>(null);
const root = ref<Root | null>(null);

onMounted(() => {
  if (reactWrapper.value) {
    const client = new NodifiClient(`${tenant.nodifiDataUrl}/api/v1/`, props.token ?? '');

    root.value = createRoot(reactWrapper.value);

    // We do dirty type things here to render the react component manually
    // inside Vue. For now, this requires casting.
    root.value.render(
      createElement(withBaseProviders(props.component as unknown as ComponentType, client), props.componentProps)
    );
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
