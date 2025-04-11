<script setup lang="ts">
  import { BasicDetails, FullDetails } from '@/Components';
  import { BasicDetailsParts, FullDetailsParts } from '@/Constants';
  import type { TypeOfNodifiEnumKindsPart } from '@nodifi/types';
  import { computed } from 'vue';

  const props = defineProps<{
    person: App.Data.Applications.PersonData & {
      incomes: App.Data.Applications.IncomeData[];
      occupancies: App.Data.Applications.OccupancyData[];
      details?: App.Data.Applications.RoleData;
    };
  }>();

  const partsGroups = [
    {
      parts: FullDetailsParts as TypeOfNodifiEnumKindsPart[],
      component: FullDetails,
    },
    {
      parts: BasicDetailsParts as TypeOfNodifiEnumKindsPart[],
      component: BasicDetails,
    },
  ];

  const getComponentByPart = computed(
    () =>
      partsGroups.find((g) => g.parts.includes(props.person.parentPartKind?.id as TypeOfNodifiEnumKindsPart))
        ?.component || null
  );
</script>

<template>
  <div>
    <p class="text-2xl font-bold">{{ person.fullname }}</p>

    <component
      v-if="getComponentByPart"
      :is="getComponentByPart"
      :person="person"
    />
  </div>
</template>
