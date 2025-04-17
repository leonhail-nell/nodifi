<script setup lang="ts">
  import { useSharedData } from '@/Composables';
  import { RenderWrapper, UnmountWrapper, type ReactWrapperRoot, type ReactWrapperType } from '@nodifi/features';
  import { onBeforeUnmount, onMounted, ref } from 'vue';

  const props = withDefaults(
    defineProps<{
      component: ReactWrapperType;
      token?: string;
      data?: object;
      router?: boolean;
      fullPage?: boolean;
    }>(),
    {
      token: undefined,
      data: undefined,
      router: false,
      fullPage: true,
    }
  );

  const { tenant, afx } = useSharedData();

  const reactRoot = ref<Element | null>(null);
  const reactRef = ref<ReactWrapperRoot | null>(null);

  onMounted(() => {
    reactRef.value = RenderWrapper(props.component, {
      apiUrl: `${tenant.nodifiDataUrl}/api/v2`,
      token: props.token ?? '',
      data: props.data,
      root: reactRoot.value,
      router: props.router,
      afx,
    });
  });

  onBeforeUnmount(() => {
    UnmountWrapper(reactRef.value);
  });
</script>

<template>
  <div
    ref="reactRoot"
    class="flex w-full flex-col"
    :class="fullPage && 'h-full'"
  ></div>
</template>
