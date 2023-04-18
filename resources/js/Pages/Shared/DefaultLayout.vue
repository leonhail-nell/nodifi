<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { NodNavigation, NodNavigationHeader } from '@positivegroup/nodifi-component-library';
import { ref } from 'vue';
import navTreeConfig from './navigationTreeConfig';

function onClick(event) {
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
    <div class="py-5 pl-5 nod-h-[94vh]">
      <NodNavigation :data="navTreeConfig" @node-clicked="onClick($event)" :is-collapsed="navCollapsed" />
    </div>
    <div class="p-5">
      <slot />
    </div>
  </div>
</template>

<style>
body {
  background-color: rgb(224 242 254);
}
</style>
