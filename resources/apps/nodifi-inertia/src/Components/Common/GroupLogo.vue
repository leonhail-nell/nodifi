<script setup lang="ts">
  import type { LogoType } from '@/Services/logo';

  const props = defineProps<{
    fallback: LogoType;
    logoUrl?: string | null;
  }>();

  // Only works as a relative path :(
  const imageUrl = new URL(`../../img/logos/${props.fallback}.png`, import.meta.url).href;
</script>

<template>
  <div>
    <img
      v-if="logoUrl"
      class="inline-block max-h-full max-w-full select-none"
      :src="logoUrl"
    />
    <img
      v-else
      class="inline-block max-h-full max-w-full select-none"
      :alt="`${props.fallback} logo`"
      :src="imageUrl"
    />
  </div>
</template>
