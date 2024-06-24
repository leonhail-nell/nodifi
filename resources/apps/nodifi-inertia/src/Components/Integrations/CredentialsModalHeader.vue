<script setup lang="ts">
import { Logo } from '@/Components';
import type { LogoType } from '@/Services/logo';

defineProps<{
  logo: LogoType;
  applicationType?: string;
}>();
</script>

<template>
  <div class="max-h-28 w-44 px-2 pb-4 pt-6">
    <Logo :logo="logo"></Logo>
    <div v-if="applicationType" class="mt-2 rounded-md bg-gray-100 py-1 text-center text-sm text-gray-400">
      {{ applicationType }}
    </div>
  </div>
</template>
