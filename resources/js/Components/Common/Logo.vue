<script setup lang="ts">
import type { LogoType } from '@/Services/logo';

const props = defineProps<{
  logo: LogoType;
}>();

// Only works as a relative path :(
const imageUrl = new URL(`../../../img/logos/${props.logo}.png`, import.meta.url).href;
</script>

<template>
  <img class="inline-block max-h-full max-w-full select-none" :alt="`${props.logo} logo`" :src="imageUrl" />
</template>
