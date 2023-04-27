<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { NodNavigation, NodNavigationHeader } from '@positivegroup/nodifi-component-library';
import { ref } from 'vue';
import navTreeConfig from './navigationTreeConfig';

function onClick(event: { url: string }) {
  if (event.url) {
    router.visit(event.url);
  }
}
const navCollapsed = ref(false);
</script>

<template>
  <div>
    <NodNavigationHeader logo="nodifi" @nav-clicked="navCollapsed = !navCollapsed" />
  </div>
  <div class="nod-flex">
    <div class="nod-h-[94vh] nod-py-5 nod-pl-5">
      <NodNavigation :data="navTreeConfig" @node-clicked="onClick($event)" :is-collapsed="navCollapsed" />
    </div>
    <div class="nod-grow nod-p-5">
      <slot />
    </div>
  </div>
</template>

<style>
body {
  background-color: rgb(229 245 251);
}
</style>
