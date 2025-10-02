<script setup lang="ts">
import { useHttp } from '@/Composables';
import { camelCase, debounce } from 'lodash';
import Dropdown from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import { onMounted, ref, watch } from 'vue';

type User = App.Data.UserData | App.Data.UserListData;

const props = defineProps<{
  modelValue?: User;
  group?: App.Data.Groups.GroupListData;
  noAutoselect?: boolean;
}>();

const emits = defineEmits<{
  (e: 'update:modelValue', user?: User): void;
}>();

const { getAccessibleUsers } = useHttp();

const loading = ref(false);
const users = ref<User[]>([]);
const usersFilter = ref('');

async function getUsers() {
  loading.value = true;
  users.value = await getAccessibleUsers(usersFilter.value ?? undefined, props.group?.id ?? undefined);
  if (users.value.length === 1 && !props.noAutoselect) {
    emits('update:modelValue', users.value[0]);
  }
  loading.value = false;
}

onMounted(() => getUsers());

watch(
  () => props.group,
  async () => await getUsers()
);

const onFilterUsers = debounce(() => getUsers(), 300);
</script>

<template>
  <div>
    <Dropdown
      :loading="loading"
      show-clear
      class="user-select-input w-full"
      :disabled="loading"
      :options="users"
      option-label="username"
      aria-describedby="select-user-error"
      :model-value="modelValue"
      placeholder="Select User"
      @update:model-value="(user: User) => emits('update:modelValue', user)"
      empty-message="No available users."
    >
      <template #header>
        <div class="rounded-t-lg bg-primary-100 px-3 py-2">
          <InputText
            class="user-select-filter-input w-full"
            placeholder="Filter users..."
            v-model="usersFilter"
            @update:model-value="onFilterUsers"
          />
        </div>
      </template>
      <template #option="{ option }">
        <div class="w-52" :id="`${camelCase(option.username)}Option`">
          <div class="font-bold">{{ option.username }}</div>
          <div class="w-full truncate font-extralight">{{ option.email }}</div>
        </div>
      </template>
    </Dropdown>
  </div>
</template>
