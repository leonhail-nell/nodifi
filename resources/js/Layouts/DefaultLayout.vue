<script setup lang="ts">
import useNavigationConfig from '@/Composables/useNavigationConfig';
import useSharedData from '@/Composables/useSharedData';
import { isLogo } from '@/Types/guards';
import initBranding from '@/initBranding';
import { router } from '@inertiajs/vue3';
import { NodNavigation, NodNavigationHeader } from '@positivegroup/nodifi-component-library';
import { ref } from 'vue';

const { tenant } = useSharedData();
const navConfig = useNavigationConfig();
const navCollapsed = ref(false);

initBranding(tenant.theme);

function onClick(event: { data?: string }) {
  if (event.data) {
    router.visit(event.data);
  }
}
</script>

<template>
  <div class="bg-primary-6">
    <div>
      <NodNavigationHeader
        :logo="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'"
        @nav-clicked="navCollapsed = !navCollapsed"
      />
    </div>
    <div class="nod-flex">
      <div class="nod-h-[94vh] nod-py-5 nod-pl-5">
        <NodNavigation :data="navConfig" @node-clicked="onClick($event)" :is-collapsed="navCollapsed" />
      </div>
      <div class="nod-grow nod-p-5">
        <slot />
      </div>
    </div>
  </div>
</template>
