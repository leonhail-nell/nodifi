<script setup lang="ts">
import { useSharedData } from '@/Composables';
import { features } from '@/Services/features';
import { computed, onMounted, ref } from 'vue';
import { GroupSelect, UserSelect } from '../Common';
import CreateApplicationSelector, { type Option } from './CreateApplicationSelector.vue';

type User = App.Data.UserData | App.Data.UserListData;
type Group = App.Data.Groups.GroupData | App.Data.Groups.GroupListData;

const emit = defineEmits<{
  (event: 'selectedUser', payload?: User): void;
  (event: 'selectedGroup', payload?: Group): void;
}>();

const { user } = useSharedData();

const groups = ref<Group[]>([]);
const selectedUser = ref<User | undefined>();
const selectedGroup = ref<Group | undefined>();
const submissionOption = ref<Option>();
const submissionOptions = ref<Option[]>([
  { display: 'Me', value: true, disable: !features.selectAppOwnerOwn(user) },
  { display: 'Another User', value: false, disable: !features.selectAppOwnerOthers(user) },
]);
const isOwnSubmission = computed(() => submissionOption?.value?.value === true);

async function onChangeOwnerSubmission(option: Option) {
  submissionOption.value = option;
  selectedGroup.value = undefined;
  if (isOwnSubmission.value) {
    assignUser(user);
  } else {
    assignUser(undefined);
  }
}

function assignUser(user?: User) {
  selectedUser.value = user;
  emit('selectedUser', user);
}

function setInitialState() {
  if (features.selectAppOwnerOwn(user)) {
    submissionOption.value = submissionOptions.value.find((o) => o.value === true);
    assignUser(user);
  } else if (features.selectAppOwnerOthers(user)) {
    submissionOption.value = submissionOptions.value.find((o) => o.value === false);
    assignUser(undefined);
  }
}

onMounted(() => {
  setInitialState();
});

function handleSelectUser(user?: User) {
  selectedGroup.value = undefined;
  emit('selectedUser', user);
}
</script>

<template>
  <div>
    <div class="text-3xl font-bold text-neutral-800">Select Application Owner</div>
    <div class="mt-7 flex w-full flex-row flex-wrap gap-y-4">
      <CreateApplicationSelector
        :model-value="submissionOption"
        :options="submissionOptions"
        @clicked="onChangeOwnerSubmission($event)"
      />
      <UserSelect
        v-if="!isOwnSubmission"
        class="ml-16 min-w-96"
        v-model="selectedUser"
        @update:model-value="handleSelectUser"
      />
    </div>
    <div class="mt-9" v-if="groups.length === 0 || groups.length > 1">
      <div class="text-3xl font-bold text-neutral-800">Select Application Group</div>
      <GroupSelect
        class="mt-7 max-w-sm"
        v-model="selectedGroup"
        :user="selectedUser?.id"
        :disabled="!selectedUser"
        @update:model-value="emit('selectedGroup', $event)"
      />
    </div>
  </div>
</template>
