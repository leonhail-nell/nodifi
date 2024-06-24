<script setup lang="ts">
import { useSharedData } from '@/Composables';
import { features } from '@/Services/features';
import type { Group, Option, User } from '@/Types';
import SelectButton from 'primevue/selectbutton';
import { computed, onMounted, ref } from 'vue';
import { GroupSelect, UserSelect } from '../Common';

defineProps<{
  selectedUser?: User;
  selectedGroup?: Group;
}>();

const emit = defineEmits<{
  (event: 'update:selectedUser', payload?: User): void;
  (event: 'update:selectedGroup', payload?: Group): void;
}>();

const { user } = useSharedData();

const submissionOption = ref<Option>();
const submissionOptions = ref<Option[]>([
  { value: 'Me', id: true, isDisabled: !features.selectAppOwnerOwn(user) },
  { value: 'Other User', id: false, isDisabled: !features.selectAppOwnerOthers(user) },
]);

const isOwnSubmission = computed(() => submissionOption?.value?.id === true);

async function onChangeOwnerSubmission(option: Option) {
  submissionOption.value = option;
  emit('update:selectedGroup', undefined);
  if (option.id) {
    assignUser(user);
    if (user.defaultGroup) {
      handleSelectGroup({
        id: user.defaultGroup.id,
        name: user.defaultGroup.name,
        slug: user.defaultGroup.slug,
      });
    }
  }
}

function assignUser(user?: User) {
  emit('update:selectedUser', user);
}

function handleSelectGroup(group?: Group) {
  emit('update:selectedGroup', group);
  if (!isOwnSubmission.value) {
    emit('update:selectedUser', undefined);
  }
}

function setInitialState() {
  if (features.selectAppOwnerOwn(user)) {
    submissionOption.value = submissionOptions.value.find((o) => o.id === true);
    assignUser(user);
    if (user.defaultGroup) {
      handleSelectGroup({
        id: user.defaultGroup.id,
        name: user.defaultGroup.name,
        slug: user.defaultGroup.slug,
      });
    }
  } else if (features.selectAppOwnerOthers(user)) {
    submissionOption.value = submissionOptions.value.find((o) => o.id === false);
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
          option-disabled="disabled"
          option-label="value"
          class="mt-2"
          :pt="{
            button: () => ({
              class: '!w-1/2 !min-h-11 !text-sm font-bold',
            }),
          }"
        />
      </div>
      <div class="w-full">
        <div class="text-sm font-semibold">Group</div>
        <GroupSelect
          class="mt-2"
          :model-value="selectedGroup"
          :user="selectedUser?.id"
          @update:model-value="handleSelectGroup"
        />
      </div>
    </div>
    <div class="mt-2" v-if="!isOwnSubmission">
      <div class="text-sm font-semibold">Other User</div>
      <UserSelect
        class="mt-2"
        :model-value="selectedUser"
        :group="selectedGroup"
        @update:model-value="emit('update:selectedUser', $event)"
      />
    </div>
  </div>
</template>
