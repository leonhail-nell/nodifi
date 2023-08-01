<script setup lang="ts">
import { Tabs } from '@/Components/Common';
import useSharedData from '@/Composables/useSharedData';
import { UserSettingsPages } from '@/Constants/Settings';
import Permissions from '@/Services/permissions';
import { route } from 'momentum-trail';
import { computed, ref } from 'vue';

const props = defineProps<{
  selected: string;
}>();

const { user } = useSharedData();

const tabs = ref([
  { label: UserSettingsPages.User, route: route('inertia.settings.user'), can: true },
  {
    label: UserSettingsPages.Intergrations,
    route: route('inertia.settings.integrations.index'),
    can: Permissions.canSelectIntegrations(user),
  },
  { label: UserSettingsPages.Group, route: route('inertia.settings.group.index'), can: true },
]);

const viewableTabs = computed(() => tabs.value.filter((tab) => tab.can));
</script>

<template>
  <Tabs :tabs="viewableTabs" :selected="props.selected" />
</template>
