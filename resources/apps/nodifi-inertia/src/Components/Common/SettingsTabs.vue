<script setup lang="ts">
import { Tabs } from '@/Components';
import { useSharedData } from '@/Composables';
import { UserSettingsPages } from '@/Constants/Settings';
import { features } from '@/Services/features';
import { route } from 'momentum-trail';
import { computed, ref } from 'vue';

const props = defineProps<{
  selected: string;
}>();

const { user } = useSharedData();

const tabs = ref([
  { label: UserSettingsPages.User, route: route('inertia.settings.user'), can: true },
  {
    label: UserSettingsPages.Integrations,
    route: route('inertia.settings.integrations.index'),
    can: features.selectIntegrations(user),
  },
  {
    label: UserSettingsPages.Group,
    route: route('inertia.settings.group.index'),
    can: features.selectGroupSettings(user),
  },
]);

const viewableTabs = computed(() => tabs.value.filter((tab) => tab.can));
</script>

<template>
  <Tabs :tabs="viewableTabs" :selected="props.selected" />
</template>
