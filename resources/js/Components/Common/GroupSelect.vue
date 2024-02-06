<script setup lang="ts">
import { useHttp, useSharedData } from '@/Composables';
import { camelCase, debounce } from 'lodash';
import Dropdown from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import { onMounted, ref } from 'vue';

const { user: userData } = useSharedData();

const props = withDefaults(
  defineProps<{
    modelValue?: App.Data.Groups.GroupListData;
    user?: string;
    disabled?: boolean;
  }>(),
  { modelValue: undefined, user: undefined, disabled: false }
);

const emits = defineEmits<{
  (e: 'update:modelValue', group?: App.Data.Groups.GroupListData): void;
}>();

const { getAccessibleGroups } = useHttp();

const loading = ref(false);
const groups = ref<App.Data.Groups.GroupListData[]>([]);
const groupsFilter = ref('');

async function getGroups() {
  loading.value = true;
  groups.value = await getAccessibleGroups(props.user, groupsFilter.value ?? undefined);

  if (groups.value.length === 1) {
    handleUpdate(groups.value[0]);
  }

  loading.value = false;
}

const handleUpdate = (group?: App.Data.Groups.GroupListData) => {
  emits('update:modelValue', group);
};

onMounted(() => {
  if (userData?.defaultGroup) {
    handleUpdate({ id: userData.defaultGroup.id, name: userData.defaultGroup.name, slug: userData.defaultGroup.slug });
  }
  getGroups();
});

const onFilterGroups = debounce(() => getGroups(), 300);
</script>

<template>
  <div>
    <Dropdown
      :loading="loading"
      class="group-select-input w-full"
      :disabled="disabled || loading"
      :options="groups"
      option-label="name"
      aria-describedby="select-group-error"
      placeholder="Select Group"
      :model-value="modelValue"
      @update:model-value="handleUpdate"
      empty-message="No available groups."
    >
      <template #header>
        <div class="rounded-t-lg bg-primary-100 px-3 py-2">
          <InputText
            class="group-select-filter-input w-full"
            placeholder="Filter groups..."
            v-model="groupsFilter"
            @update:model-value="onFilterGroups"
          />
        </div>
      </template>
      <template #option="{ option }">
        <div class="w-52" :id="`${camelCase(option.slug)}Option`">
          <div class="font-bold">{{ option.name }}</div>
          <div class="w-full truncate font-extralight">{{ option.slug }}</div>
        </div>
      </template>
    </Dropdown>
  </div>
</template>
