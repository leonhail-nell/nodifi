<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import { router } from '@inertiajs/vue3';
import { get } from '@vueuse/core';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Dropdown from 'primevue/dropdown';
import type { DynamicDialogInstance } from 'primevue/dynamicdialogoptions';
import type { ComputedRef } from 'vue';
import { ref } from 'vue';
import { injectStrict } from '../Services/util';

const { user } = useSharedData();
const dialogRef = injectStrict<ComputedRef<DynamicDialogInstance>>('dialogRef');

const selectedGroup = ref(user.groups[0]);

function onSave() {
  router.put(
    route('inertia.settings.user.default-group.update'),
    {
      default_group_id: get(selectedGroup)?.id,
      with_notification: false,
    },
    {
      onSuccess: () => {
        get(dialogRef).close();
      },
    }
  );
}
</script>

<template>
  <div>
    <p class="tracking-tight text-gray-600">
      The selected group will be used throughout the Nodifi platform. You can change your selection on the user settings
      page.
    </p>
    <div class="mt-2 grid grid-cols-3 gap-4">
      <div class="col-span-3 my-6">
        <div class="mt-2">
          <Dropdown class="w-full" v-model="selectedGroup" :options="user.groups" option-label="name" />
        </div>
      </div>
    </div>
  </div>
  <div class="mt-4 flex flex-row-reverse justify-between">
    <Button label="Save" severity="primary" :disabled="!selectedGroup" @click="onSave" />
  </div>
</template>
