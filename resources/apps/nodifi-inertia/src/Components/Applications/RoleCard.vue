<script setup lang="ts">
  import { type TypeOfEnumsApplicationsRoleType } from '@nodifi/types';

  defineProps<{
    role: App.Data.Applications.RoleData;
  }>();

  const emit = defineEmits<{
    (event: 'select', payload?: { id: string; type: TypeOfEnumsApplicationsRoleType }): void;
  }>();
</script>

<template>
  <div
    class="flex cursor-pointer flex-col rounded-md border border-primary-500"
    @click="emit('select', { id: role.key, type: role.type as TypeOfEnumsApplicationsRoleType })"
  >
    <div class="grow p-3 text-left">
      <div class="mb-2">
        <p class="text-lg font-semibold leading-5 text-primary-500">{{ role.title }}</p>
        <p class="text-sm font-semibold">{{ role.kind?.name }}</p>
      </div>
      <div
        v-if="role.primaryDetail || role.secondaryDetail"
        class="mb-2"
      >
        <p
          v-if="role.primaryDetail"
          class="text-gray-400"
          >{{ role.primaryDetail }}</p
        >
        <p
          v-if="role.secondaryDetail"
          class="text-gray-400"
          >{{ role.secondaryDetail }}</p
        >
      </div>
    </div>
    <div class="bg-primary-500 p-2">
      <p class="text-sm font-semibold text-white">{{ role.parentKind?.name }}</p>
    </div>
  </div>
</template>
