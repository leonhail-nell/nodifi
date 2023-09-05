<script setup lang="ts">
import { useHttp } from '@/Composables';
import { debounce } from 'lodash';
import Dropdown from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import { onMounted, ref } from 'vue';

defineProps<{
  modelValue?: App.Data.Groups.GroupListData;
}>();

const emits = defineEmits<{
  (e: 'update:modelValue', group: App.Data.Groups.GroupListData): void;
  (e: 'changed', group: App.Data.Groups.GroupListData): void;
}>();

const { getAccessibleGroups } = useHttp();

const loading = ref(false);
const groups = ref<App.Data.Groups.GroupListData[]>([]);
const groupsFilter = ref('');

async function getGroups() {
  loading.value = true;
  groups.value = await getAccessibleGroups(undefined, groupsFilter.value ?? undefined);
  loading.value = false;
}

onMounted(() => getGroups());
const onFilterGroups = debounce(() => getGroups(), 300);
</script>

<template>
  <div>
    <Dropdown
      :loading="loading"
      class="group-select-input w-full"
      :disabled="loading"
      :options="groups"
      option-label="name"
      aria-describedby="select-group-error"
      :model-value="modelValue"
      @update:model-value="(group: App.Data.Groups.GroupListData) => emits('update:modelValue', group)"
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
      <template #option="slotProps">
        <div class="w-52">
          <div class="font-bold">{{ slotProps.option.name }}</div>
          <div class="w-full truncate font-extralight">{{ slotProps.option.slug }}</div>
        </div>
      </template>
    </Dropdown>
  </div>
</template>
