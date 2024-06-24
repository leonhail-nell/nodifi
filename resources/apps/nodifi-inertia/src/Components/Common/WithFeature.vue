<script setup lang="ts">
import { useSharedData } from '@/Composables';
import { withFeature, type Feature } from '@/Services/features';

const { user } = useSharedData();

const props = withDefaults(
  defineProps<{
    feature?: Feature | Feature[];
  }>(),
  {
    feature: () => [],
  }
);
</script>

<template>
  <slot v-if="withFeature(props.feature, user)"></slot>
</template>
