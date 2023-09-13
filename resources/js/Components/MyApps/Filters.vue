<script setup lang="ts">
import { debounce } from 'lodash';
import Button from 'primevue/button';
import Dropdown, { type DropdownChangeEvent } from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import { ref } from 'vue';

const props = defineProps<{
  defaultNameFilter?: string;
  defaultUserFilter?: string;
  users: Array<App.Data.UserListData>;
}>();

const emits = defineEmits<{
  (e: 'filtered-name', name: string): void;
  (e: 'filtered-user', user?: string): void;
  (e: 'filters-cleared'): void;
}>();

const nameFilter = ref(props.defaultNameFilter ?? '');
const userFilter = ref<string | undefined>(props.defaultUserFilter);

const onFilterNameDebounced = debounce(() => {
  emits('filtered-name', nameFilter.value);
}, 400);

function onFilterUser(ev: DropdownChangeEvent) {
  emits('filtered-user', ev.value ? ev.value.id : undefined);
}

function onClearFilter() {
  nameFilter.value = '';
  userFilter.value = undefined;
  emits('filters-cleared');
}
</script>

<template>
  <div class="border-y border-gray-200 bg-gray-50 p-4">
    <div class="flex flex-col justify-between md:flex-row">
      <div class="flex flex-col items-center md:flex-row">
        <div class="mb-2 md:mb-0">
          <Dropdown
            show-clear
            filter
            input-class="w-32"
            placeholder="Filter users..."
            v-model="userFilter"
            :options="users"
            option-label="username"
            class="md:mr-1"
            @change="onFilterUser"
          />
        </div>
        <div class="mb-2 md:mb-0">
          <InputText class="h-full" @keyup="onFilterNameDebounced" v-model="nameFilter" placeholder="Filter name..." />
        </div>
      </div>
      <div class="flex flex-col items-center md:flex-row">
        <div class="mb-2 md:mb-0">
          <Button label="Clear Filters" severity="secondary" rounded raised size="small" @click="onClearFilter()" />
        </div>
      </div>
    </div>
  </div>
</template>
