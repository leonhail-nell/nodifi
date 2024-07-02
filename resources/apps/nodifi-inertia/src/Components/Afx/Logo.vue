<script setup lang="ts">
import type { LogoType } from '@/Services/logo';

const props = defineProps<{
  logo: LogoType;
}>();

const imageUrl = new URL(`../../../../../../public/assets/img/${props.logo}.png`, import.meta.url).href;
</script>

<template>
  <img class="inline-block max-h-full max-w-full select-none" :alt="`${props.logo} logo`" :src="imageUrl" />
</template>
