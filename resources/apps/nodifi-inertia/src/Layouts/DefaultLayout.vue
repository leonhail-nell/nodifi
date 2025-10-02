<script setup lang="ts">
import { ApplicationLayout, EmbedLayout, Notification } from '@/Components';
import { AfxLayout } from '@/Components/Afx';
import { useEmbed, useSharedData, useTheme } from '@/Composables';
import ConfirmDialog from 'primevue/confirmdialog';
import DynamicDialog from 'primevue/dynamicdialog';
import { onBeforeMount } from 'vue';

const embed = useEmbed();
const { afx } = useSharedData();
const { setColours } = useTheme();

onBeforeMount(() => {
  setColours();
});
</script>

<template>
  <div class="h-screen w-screen">
    <Notification />
    <ConfirmDialog :draggable="false">
      <template #accepticon>
        <div></div>
      </template>
      <template #rejecticon>
        <div></div>
      </template>
    </ConfirmDialog>
    <DynamicDialog />
    <EmbedLayout v-if="embed">
      <slot />
    </EmbedLayout>
    <AfxLayout v-else-if="afx">
      <slot />
    </AfxLayout>
    <ApplicationLayout v-else>
      <slot />
    </ApplicationLayout>
  </div>
</template>
