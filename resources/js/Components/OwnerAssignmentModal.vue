<script setup lang="ts">
import Permissions from '@/Services/permissions';
import useVuelidate from '@vuelidate/core';
import { helpers, required } from '@vuelidate/validators';
import { sortBy } from 'lodash';
import Button from 'primevue/button';
import Dropdown from 'primevue/dropdown';
import type { DynamicDialogInstance } from 'primevue/dynamicdialogoptions';
import SelectButton from 'primevue/selectbutton';
import type { ComputedRef } from 'vue';
import { ref } from 'vue';
import { injectStrict } from '../Services/util';

const dialogRef = injectStrict<ComputedRef<DynamicDialogInstance>>('dialogRef');

const user = dialogRef.value.data.user;

const rules = {
  selectedUser: { required: helpers.withMessage('Please select a user.', required) },
  selectedGroup: { required: helpers.withMessage('Please select a group.', required) },
};

const selectedUser = ref<App.Data.UserData | undefined>(Permissions.canSelectAppOwnerOthers(user) ? user : undefined);
const selectedGroup = ref<App.Data.Groups.GroupData | undefined>();
const ownerSubmission = ref(Permissions.canSelectAppOwnerOwn(user) ? true : false);
const ownerSubmissionOptions = ref([
  { label: 'Me', value: true },
  { label: 'Another User', value: false },
]);
const groups = ref<App.Data.Groups.GroupData[]>(Permissions.canSelectAppOwnerOwn(user) ? user.groups : []);

const v = useVuelidate(rules, { selectedUser, selectedGroup });

function onUpdateUser() {
  groups.value = selectedUser.value?.groups || [];
  if (groups.value.length === 1) {
    selectedGroup.value = groups.value[0];
  }
}

async function onConfirm() {
  if (!(await v.value.$validate())) {
    return;
  }
  dialogRef.value.close({
    success: true,
    user: selectedUser.value,
    group: selectedGroup.value,
  });
}
</script>

<template>
  <div v-if="Permissions.canSelectAppOwnerOthers(user)">
    <div class="text-base font-normal leading-9 tracking-tight text-gray-600">
      Who do you want to assign as the owner of this application?
    </div>
    <div class="mt-2 grid grid-cols-3 gap-4">
      <div class="col-span-2">
        <div
          class="w-fit"
          v-tooltip.top="{
            value: 'Current user can only create applications for other users',
            disabled: Permissions.canSelectAppOwnerOthers(user) && Permissions.canSelectAppOwnerOwn(user),
          }"
        >
          <SelectButton
            v-model="ownerSubmission"
            :options="ownerSubmissionOptions"
            option-label="label"
            option-value="value"
            :disabled="!Permissions.canSelectAppOwnerOwn(user) ? true : false"
            unselectable
          />
        </div>
      </div>
      <div class="col-span-3">
        <label for="select-user" class="block select-none text-sm font-semibold leading-6 text-gray-900"
          >Select User</label
        >
        <div class="mt-2">
          <Dropdown
            class="w-2/4"
            :class="[v.selectedUser.$errors.length > 0 && 'p-invalid']"
            id="select-user"
            :disabled="ownerSubmission"
            :options="sortBy(dialogRef.data.users, (user: App.Data.UserData) => user.username)"
            option-label="username"
            v-model="selectedUser"
            @update:model-value="onUpdateUser"
            @blur="v.selectedUser.$touch"
            filter
            aria-describedby="select-user-error"
          >
            <template #option="slotProps">
              <div class="w-52">
                <div class="font-bold">{{ slotProps.option.username }}</div>
                <div class="w-full truncate font-extralight">{{ slotProps.option.email }}</div>
              </div>
            </template>
          </Dropdown>
          <div>
            <small class="p-error" id="select-user-error">{{ v.selectedUser.$errors[0]?.$message || '&nbsp;' }}</small>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div>
    <div class="text-base font-normal leading-9 tracking-tight text-gray-600">
      Which group do you want to assign the application to?
    </div>
    <div class="mt-2 grid grid-cols-3 gap-4">
      <div class="col-span-3">
        <label for="select-group" class="block select-none text-sm font-semibold leading-6 text-gray-900"
          >Select Group</label
        >
        <div class="mt-2">
          <Dropdown
            class="w-2/4"
            :class="[v.selectedGroup.$errors.length > 0 && 'p-invalid']"
            id="select-group"
            :options="sortBy(groups, (user: App.Data.Groups.GroupData) => user.name)"
            option-label="name"
            aria-describedby="select-group-error"
            v-model="selectedGroup"
            @blur="v.selectedGroup.$touch"
          >
            <template #option="slotProps">
              <div class="w-52">
                <div class="font-bold">{{ slotProps.option.name }}</div>
                <div class="w-full truncate font-extralight">{{ slotProps.option.slug }}</div>
              </div>
            </template>
          </Dropdown>
          <div>
            <small class="p-error" id="select-group-error">{{
              v.selectedGroup.$errors[0]?.$message || '&nbsp;'
            }}</small>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-4 flex justify-between">
    <div>
      <Button label="Cancel" outlined plain @click="dialogRef.close({ success: false })" />
    </div>
    <Button label="Confirm" severity="primary" @click="onConfirm" />
  </div>
</template>
