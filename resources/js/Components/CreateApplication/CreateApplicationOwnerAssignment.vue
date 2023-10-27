<script setup lang="ts">
import { useSharedData } from '@/Composables';
import { features } from '@/Services/features';
import SelectButton from 'primevue/selectbutton';
import { computed, onMounted, ref } from 'vue';
import { GroupSelect, UserSelect } from '../Common';
import { type Option } from './CreateApplicationSelector.vue';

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
  { display: 'Other User', value: false, disable: !features.selectAppOwnerOthers(user) },
]);
const isOwnSubmission = computed(() => submissionOption?.value?.value === true);

async function onChangeOwnerSubmission(option: Option) {
  submissionOption.value = option;
  selectedGroup.value = undefined;
  emit('selectedGroup', undefined);
  assignUser(user);
}

function assignUser(user?: User) {
  selectedUser.value = user;
  emit('selectedUser', user);
}

function handleSelectGroup(group?: Group) {
  emit('selectedGroup', group);
  if (!isOwnSubmission.value) {
    selectedUser.value = undefined;
    emit('selectedUser', undefined);
  }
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
</script>

<template>
  <div>
    <div class="text-xl font-semibold text-neutral-800">Application Owner</div>
    <div></div>
    <div class="mt-3 grid grid-cols-1 gap-x-5 gap-y-3 md:grid-cols-2">
      <div class="w-full">
        <div class="text-sm font-semibold">Owner</div>
        <SelectButton
          id="ownerAssignment"
          :model-value="submissionOption"
          @update:model-value="onChangeOwnerSubmission($event)"
          :unselectable="true"
          :options="submissionOptions"
          option-label="display"
          class="mt-2"
          :pt="{
            button: () => ({
              class: '!w-1/2 !min-h-11 !text-sm font-bold',
            }),
          }"
        />
      </div>
      <div class="w-full" v-if="groups.length === 0 || groups.length > 1">
        <div class="text-sm font-semibold">Group</div>
        <GroupSelect
          class="mt-2"
          v-model="selectedGroup"
          :user="selectedUser?.id"
          @update:model-value="handleSelectGroup"
        />
      </div>
    </div>
    <div class="mt-2" v-if="!isOwnSubmission">
      <div class="text-sm font-semibold">Other User</div>
      <UserSelect
        class="mt-2"
        v-model="selectedUser"
        :group="selectedGroup"
        @update:model-value="emit('selectedUser', $event)"
      />
    </div>
  </div>
</template>
