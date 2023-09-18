<script setup lang="ts">
import { useApplicationTabs } from '@/Composables';
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';
import type { MenuItem } from 'primevue/menuitem';
import { computed, ref } from 'vue';
import { DropdownMenu } from '../Common';

const props = defineProps<{
  application: App.Data.Applications.ApplicationListData;
}>();

const { applicationRoot } = useApplicationTabs(props.application);

const items = ref<MenuItem[] & { available?: () => boolean }>([
  { label: 'Show', command: () => show(), available: () => !isArchived.value },
  { label: 'Edit', command: () => edit(), available: () => isDraft.value && !isArchived.value },
  { label: 'Print', command: () => print(), available: () => !isArchived.value },
  { label: 'Clone', command: () => clone(), available: () => !isArchived.value },
  { label: 'Files', command: () => files(), available: () => !isArchived.value },
  { label: 'Archive', command: () => archive(), available: () => !isArchived.value },
  { label: 'Unarchive', command: () => unarchive(), available: () => isArchived.value },
]);

const availableItems = computed<MenuItem[]>(() => items.value.filter((item) => item?.available()));

const isDraft = computed(() => props.application.status === 'Draft');

const isArchived = computed(() => Boolean(props.application.archivedAt));

function show() {
  router.visit(applicationRoot.value);
}

function edit() {
  router.visit(route('inertia.applications.show', props.application.guid));
}

function print() {
  window.location.href = route(`inertia.applications.print`, props.application.guid);
}

function clone() {
  router.post(route(`inertia.applications.clone`, props.application.guid));
}

function files() {
  router.visit(route('inertia.applications.files', props.application.guid));
}

function archive() {
  router.post(route(`inertia.applications.archive`, props.application.guid));
}

function unarchive() {
  router.post(route(`inertia.applications.unarchive`, props.application.guid));
}
</script>

<template>
  <DropdownMenu v-if="availableItems.length" :items="availableItems" />
</template>
