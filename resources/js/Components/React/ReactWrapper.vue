<script setup lang="tsx">
import { useSharedData } from '@/Composables';
import { NodifiClient, withBaseProviders, withBrowserRouter } from 'nodifi-react';
import { createElement, type ElementType } from 'react';
import ReactDOM from 'react-dom';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps<{
  component: ElementType;
  token?: string;
  data?: object;
}>();

const { tenant } = useSharedData();

const reactRoot = ref<Element | null>(null);

const client = computed(() => {
  return new NodifiClient(`${tenant.nodifiDataUrl}/api/v2`, props.token ?? '');
});

onMounted(() => {
  ReactDOM.render(
    createElement(withBaseProviders(withBrowserRouter(props.component), client.value), { ...props.data }),
    reactRoot.value
  );
});

onBeforeUnmount(() => {
  ReactDOM.unmountComponentAtNode(reactRoot.value as Element);
});
</script>

<template>
  <div ref="reactRoot" class="flex h-full w-full flex-col"></div>
</template>
