<script setup lang="ts">
  import { ApplicationInertia } from '@/Constants';
  import { router } from '@inertiajs/core';
  import {
    NodifiEnumValuesApplicationStage,
    NodifiEnumValuesApplicationStatus,
    NodifiEnumValuesApplicationTarget,
  } from '@nodifi/types';
  import { route } from 'momentum-trail';
  import type { MenuItem } from 'primevue/menuitem';
  import { computed, ref } from 'vue';
  import { DropdownMenu } from '../Common';

  const props = defineProps<{
    application: App.Data.Applications.ApplicationListData;
  }>();

  const items = ref<MenuItem[] & { available?: () => boolean }>([
    { label: 'Show', command: () => show(), available: () => !isArchived.value },
    { label: 'Edit', command: () => edit(), available: () => isDraft.value && !isArchived.value },
    { label: 'Print', command: () => print(), available: () => !isArchived.value },
    { label: 'Clone', command: () => clone(), available: () => !isArchived.value },
    { label: 'Files', command: () => files(), available: () => !isArchived.value },
    { label: 'Withdraw', command: () => withdraw(), available: () => !isArchived.value && isAssisterSubmission.value },
    { label: 'Close as Won', command: () => close(true), available: () => !isArchived.value && isSubmission.value },
    { label: 'Close as Lost', command: () => close(false), available: () => !isArchived.value && isSubmission.value },
    { label: 'Archive', command: () => archive(), available: () => !isArchived.value },
    { label: 'Unarchive', command: () => unarchive(), available: () => isArchived.value },
  ]);

  const availableItems = computed<MenuItem[]>(() => items.value.filter((item) => item?.available()));

  const isDraft = computed(() => props.application.status === 'Draft');

  const isArchived = computed(() => Boolean(props.application.archivedAt));

  const isSubmission = computed(() =>
    (
      [
        NodifiEnumValuesApplicationStatus.Review,
        NodifiEnumValuesApplicationStatus.Approved,
        NodifiEnumValuesApplicationStatus.Submitted,
        NodifiEnumValuesApplicationStatus.Committed,
      ] as string[]
    ).includes(props.application.status)
  );

  const isAssisterSubmission = computed(
    () => isSubmission.value && props.application.target === NodifiEnumValuesApplicationTarget.Assister
  );

  function show() {
    router.visit(route(ApplicationInertia.LoanDetails, props.application.guid));
  }

  function edit() {
    router.visit(route('inertia.applications.edit', props.application.guid));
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

  function close(isWon: boolean) {
    router.post(route(`inertia.applications.close`, props.application.guid), {
      stage: isWon ? NodifiEnumValuesApplicationStage.Won : NodifiEnumValuesApplicationStage.Lost,
    });
  }

  function withdraw() {
    router.visit(route(`inertia.applications.withdraw.show`, props.application.guid));
  }
</script>

<template>
  <DropdownMenu
    v-if="availableItems.length"
    :items="availableItems"
  />
</template>
