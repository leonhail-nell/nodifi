<script setup lang="ts">
import { debounce } from 'lodash';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import { ref } from 'vue';
import { UserSelect } from '../Common';

const props = defineProps<{
  defaultNameFilter?: string;
}>();

const emits = defineEmits<{
  (e: 'filtered-name', name: string): void;
  (e: 'filtered-user', user?: string): void;
  (e: 'filters-cleared'): void;
}>();

const nameFilter = ref(props.defaultNameFilter ?? '');
const user = ref<App.Data.UserListData>();

const onFilterNameDebounced = debounce(() => {
  emits('filtered-name', nameFilter.value);
}, 400);

function onFilterUser(user?: App.Data.UserListData) {
  emits('filtered-user', user ? user.id : undefined);
}

function onClearFilter() {
  nameFilter.value = '';
  user.value = undefined;
  emits('filters-cleared');
}
</script>

<template>
  <div class="flex flex-col justify-between md:flex-row">
    <div class="flex flex-col items-center md:flex-row">
      <div class="mb-2 mr-2 md:mb-0">
        <UserSelect v-model="user" @update:model-value="onFilterUser" no-autoselect />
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
</template>
