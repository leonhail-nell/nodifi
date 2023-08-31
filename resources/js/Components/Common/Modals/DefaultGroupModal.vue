<script setup lang="ts">
import { useHttp } from '@/Composables';
import { injectStrict } from '@/Services/util';
import { router } from '@inertiajs/vue3';
import { get } from '@vueuse/core';
import { debounce } from 'lodash';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Dropdown from 'primevue/dropdown';
import type { DynamicDialogInstance } from 'primevue/dynamicdialogoptions';
import InputText from 'primevue/inputtext';
import { onMounted, ref, type ComputedRef } from 'vue';

const { getAccessibleGroups } = useHttp();
const dialogRef = injectStrict<ComputedRef<DynamicDialogInstance>>('dialogRef');

const groups = ref<App.Data.Groups.GroupListData[]>([]);
const selectedGroup = ref<App.Data.Groups.GroupListData>();
const groupsFilter = ref('');
const loading = ref(false);

onMounted(async () => {
  await getGroups();
  if (groups.value.length === 1) {
    selectedGroup.value = groups.value[0];
  }
});

const onFilterGroups = debounce(() => getGroups(), 300);

async function getGroups() {
  loading.value = true;
  groups.value = await getAccessibleGroups(undefined, groupsFilter.value ?? undefined);
  loading.value = false;
}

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
  <div id="defaultGroupModal">
    <div>
      <p class="tracking-tight text-gray-600">
        The selected group will be used throughout the Nodifi platform. You can change your selection on the user
        settings page.
      </p>
      <div class="mt-2 grid grid-cols-3 gap-4">
        <div class="col-span-3 my-6">
          <div class="mt-2">
            <Dropdown
              id="defaultGroupModalGroups"
              :loading="loading"
              class="w-full"
              :disabled="loading"
              :options="groups"
              option-label="name"
              aria-describedby="select-group-error"
              v-model="selectedGroup"
              empty-message="No available groups."
            >
              <template #header>
                <div class="rounded-t-lg bg-primary-100 px-3 py-2">
                  <InputText
                    id="defaultGroupModalGroupsFilter"
                    class="w-full"
                    placeholder="Filter groups..."
                    v-model="groupsFilter"
                    @update:model-value="onFilterGroups"
                  />
                </div>
              </template>
              <template #option="slotProps">
                <div class="w-52">
                  <div class="font-bold">{{ slotProps.option.name }}</div>
                  <div class="w-full truncate font-extralight">{{ slotProps.option.slug }}</div>
                </div>
              </template>
            </Dropdown>
          </div>
        </div>
      </div>
    </div>
    <div class="mt-4 flex flex-row-reverse justify-between">
      <Button
        label="Save"
        id="defaultGroupModalConfirm"
        severity="primary"
        :disabled="!selectedGroup"
        @click="onSave"
      />
    </div>
  </div>
</template>
