<script setup lang="ts">
import { EllipsisHorizontalIcon } from '@heroicons/vue/24/solid';
import Button from 'primevue/button';
import Menu from 'primevue/menu';
import type { MenuItem } from 'primevue/menuitem';
import { ref } from 'vue';

defineProps<{
  items: Array<MenuItem>;
}>();

const menu = ref();
</script>

<template>
  <div>
    <Button
      class="!h-8 !w-8 !p-0"
      @click="(event) => menu.toggle(event)"
      severity="primary"
      text
      rounded
      raised
      size="small"
    >
      <template #icon>
        <EllipsisHorizontalIcon />
      </template>
    </Button>
    <Menu ref="menu" :model="items" :popup="true" />
  </div>
</template>
