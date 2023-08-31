<script setup lang="ts">
import { useHttp, useSharedData } from '@/Composables';
import Permissions from '@/Services/permissions';
import { injectStrict } from '@/Services/util';
import useVuelidate from '@vuelidate/core';
import { helpers, required } from '@vuelidate/validators';
import { debounce } from 'lodash';
import Button from 'primevue/button';
import Dropdown from 'primevue/dropdown';
import type { DynamicDialogInstance } from 'primevue/dynamicdialogoptions';
import InlineMessage from 'primevue/inlinemessage';
import InputText from 'primevue/inputtext';
import SelectButton from 'primevue/selectbutton';
import { onMounted, ref, type ComputedRef } from 'vue';

type User = App.Data.UserData | App.Data.UserListData;
type Group = App.Data.Groups.GroupData | App.Data.Groups.GroupListData;

const dialogRef = injectStrict<ComputedRef<DynamicDialogInstance>>('dialogRef');

const { user } = useSharedData();
const { getAccessibleUsers, getAccessibleGroups } = useHttp();

const rules = {
  selectedUser: { required: helpers.withMessage('Please select a user.', required) },
  selectedGroup: { required: helpers.withMessage('Please select a group.', required) },
};

const loading = ref(false);
const users = ref<User[]>([]);
const selectedUser = ref<User | undefined>(Permissions.canSelectAppOwnerOwn(user) ? user : undefined);
const usersFilter = ref('');
const groups = ref<Group[]>([]);
const selectedGroup = ref<Group | undefined>(user.defaultGroup || undefined);
const groupsFilter = ref('');
const ownerSubmission = ref(Permissions.canSelectAppOwnerOwn(user));
const ownerSubmissionOptions = ref([
  { label: 'Me', value: true },
  { label: 'Another User', value: false },
]);

const v = useVuelidate(rules, { selectedUser, selectedGroup });

async function getUsers() {
  loading.value = true;
  users.value = (await getAccessibleUsers(usersFilter.value ?? undefined)).filter((u) => u.id !== user.id);
  if (users.value.length === 1) {
    selectedUser.value = users.value[0];
    getGroups();
  }
  loading.value = false;
}

async function getGroups() {
  if (selectedUser?.value) {
    loading.value = true;
    groups.value = await getAccessibleGroups(selectedUser.value.id, groupsFilter.value ?? undefined);
    if (groups.value.length === 1) {
      selectedGroup.value = groups.value[0];
    }
    loading.value = false;
  }
}

onMounted(() => getGroups());

const onFilterUsers = debounce(() => getUsers(), 300);

const onFilterGroups = debounce(() => getGroups(), 300);

async function onChangeOwnerSubmission(isOwn: boolean) {
  usersFilter.value = '';
  selectedGroup.value = undefined;
  groupsFilter.value = '';
  if (isOwn) {
    selectedUser.value = user;
    getGroups();
  } else {
    selectedUser.value = undefined;
    getUsers();
  }
}

async function onConfirm() {
  if (await v.value.$validate()) {
    dialogRef.value.close({
      success: true,
      user: selectedUser.value,
      group: selectedGroup.value,
    });
  }
}
</script>

<template>
  <div id="ownerAssignmentModal">
    <div v-if="Permissions.canSelectAppOwnerOthers(user)">
      <div class="mt-2 grid grid-cols-3 gap-4">
        <div class="col-span-2">
          <div
            class="w-fit"
            v-tooltip.top="{
              value: 'You can only create applications for other users',
              disabled: Permissions.canSelectAppOwnerOthers(user) && Permissions.canSelectAppOwnerOwn(user),
            }"
          >
            <SelectButton
              id="ownerAssignmentModalOwnerSubmission"
              v-model="ownerSubmission"
              @update:model-value="onChangeOwnerSubmission"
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
              id="ownerAssignmentModalUsers"
              :loading="loading"
              class="w-2/4"
              :class="[v.selectedUser.$errors.length > 0 && 'p-invalid']"
              :disabled="ownerSubmission || loading"
              :options="users"
              option-label="username"
              v-model="selectedUser"
              @update:model-value="() => getGroups()"
              @blur="v.selectedUser.$touch"
              empty-message="No available users."
              aria-describedby="select-user-error"
            >
              <template #header>
                <div class="rounded-t-lg bg-primary-100 px-3 py-2">
                  <InputText
                    id="ownerAssignmentModalUsersFilter"
                    class="w-full"
                    placeholder="Filter users..."
                    v-model="usersFilter"
                    @update:model-value="onFilterUsers"
                  />
                </div>
              </template>
              <template #option="slotProps">
                <div class="w-52">
                  <div class="font-bold">{{ slotProps.option.username }}</div>
                  <div class="w-full truncate font-extralight">{{ slotProps.option.email }}</div>
                </div>
              </template>
            </Dropdown>
            <div>
              <small class="p-error" id="select-user-error">{{
                v.selectedUser.$errors[0]?.$message || '&nbsp;'
              }}</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="pb-4" v-if="!Permissions.canSelectAppOwnerOthers(user)">
      <InlineMessage severity="info">You can only assign to yourself.</InlineMessage>
    </div>
    <div>
      <div class="mt-2 grid grid-cols-3 gap-4">
        <div class="col-span-3">
          <label for="select-group" class="block select-none text-sm font-semibold leading-6 text-gray-900"
            >Select Group</label
          >
          <div class="mt-2">
            <Dropdown
              id="ownerAssignmentModalGroups"
              :loading="loading"
              class="w-2/4"
              :class="[v.selectedGroup.$errors.length > 0 && 'p-invalid']"
              :disabled="selectedUser === undefined || loading"
              :options="groups"
              option-label="name"
              aria-describedby="select-group-error"
              v-model="selectedGroup"
              @blur="v.selectedGroup.$touch"
              empty-message="No available groups."
            >
              <template #header>
                <div class="rounded-t-lg bg-primary-100 px-3 py-2">
                  <InputText
                    id="ownerAssignmentModalGroupsFilter"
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
      <Button
        :disabled="loading"
        id="ownerAssignmentModalConfirm"
        label="Confirm"
        severity="primary"
        @click="onConfirm"
      />
    </div>
  </div>
</template>
