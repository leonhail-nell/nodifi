<script setup lang="ts">
import { ApplicationActions, ColumnItem, PersonCards, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import {
  ApplicationPages,
  AssetParent,
  AssetParentRows,
  AssetRows,
  AssetsConfiguration,
  ExpenseRows,
  LiabilityRows,
} from '@/Constants';
import { currencyFormat } from '@/Services/currency';
import { parseAssetsData } from '@/Services/data';
import { type ApplicationConfiguration, type KeyOfAssetsConfiguration } from '@/Types';
import { Head } from '@inertiajs/vue3';
import Badge from 'primevue/badge';
import Checkbox from 'primevue/checkbox';
import Chip from 'primevue/chip';
import Column from 'primevue/column';
import ColumnGroup from 'primevue/columngroup';
import DataTable from 'primevue/datatable';
import Row from 'primevue/row';
import { ref } from 'vue';

type PersonData = App.Data.Applications.PersonData & {
  assets: App.Data.Applications.AssetData[];
  liabilities: App.Data.Applications.LiabilityData[];
  expenses: App.Data.Applications.ExpenseData[];
};

type PeopleData = PersonData[];

type ApplicationData = App.Data.Applications.ApplicationData & {
  assets: App.Data.Applications.AssetData[];
  liabilities: App.Data.Applications.LiabilityData[];
  expenses: App.Data.Applications.ExpenseData[];
};

const props = defineProps<{
  people: PeopleData;
  application: ApplicationData;
}>();

const DEFAULT_INDEX = 0;

const { applicationTabs, selectedTab } = useApplicationTabs(props.application.guid);

const expandedRows = ref([]);

const selectedPerson = ref(props.people.length > 1 ? props.application : (props.people[DEFAULT_INDEX] as PersonData));

const checkPaidOut = (liabilities: App.Data.Applications.LiabilityData[]): boolean =>
  liabilities?.some((l) => !l.toBePaidOut);

const showRowItem = (key: KeyOfAssetsConfiguration, item: string) => {
  const configObj = AssetsConfiguration[key];
  const config: string[] = configObj?.rows || [];

  return config.includes(item);
};

const showChildRowItem = (key: KeyOfAssetsConfiguration, kind: string, item: string) => {
  const configObj = AssetsConfiguration[key]?.details as ApplicationConfiguration;
  const config: string[] = configObj[kind]?.rows || [];

  return config.includes(item);
};
</script>

<template>
  <div>
    <Head :title="ApplicationPages.AssetsLiabilities" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="My App" :sub-page="application.name">
        <template #actions>
          <ApplicationActions />
        </template>
      </Title>

      <div class="col-span-12 mb-8 flex flex-col rounded-md bg-white p-6 pb-12 drop-shadow-md">
        <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

        <PersonCards
          :people="people"
          :application="application"
          :selected="selectedPerson as typeof selectedPerson"
          @select="selected => (selectedPerson = selected as typeof selectedPerson)"
          grouped
        />

        <div class="col-span-4 mt-6">
          <DataTable
            v-model:expandedRows="expandedRows"
            :value="parseAssetsData(selectedPerson).filter((data) => data.items.length > 0)"
            data-key="id"
          >
            <template #empty>
              <div class="flex justify-center">
                <Chip label="No assets or liabilities found" />
              </div>
            </template>

            <ColumnGroup type="header">
              <Row>
                <Column />
                <Column header="Type" />
                <Column>
                  <template #header>
                    <div class="flex grow flex-col">
                      <p class="text-right text-base font-bold text-current">Total Asset Value</p>
                      <p class="text-right text-base font-bold text-current">
                        {{ selectedPerson?.totalAssetValue.currency }}
                      </p>
                    </div>
                  </template>
                </Column>
                <Column>
                  <template #header>
                    <div class="flex grow flex-col">
                      <p class="text-right text-base font-bold text-current">Total Borrowed</p>
                      <p class="text-right text-base font-bold text-current">
                        {{ selectedPerson?.totalBorrowed.currency }}
                      </p>
                    </div>
                  </template>
                </Column>
                <Column>
                  <template #header>
                    <div class="flex grow flex-col">
                      <p class="text-right text-base font-bold text-current">Total Owing</p>
                      <p class="text-right text-base font-bold text-current">
                        {{ selectedPerson?.totalOwing.currency }}
                      </p>
                    </div>
                  </template>
                </Column>
              </Row>
            </ColumnGroup>
            <Column expander />
            <Column>
              <template #body="{ data }">
                <div class="flex flex-row items-start justify-start">
                  <ColumnItem class="mr-2 mt-2 text-xl font-bold text-current" :value="data.title" />
                  <Badge :value="data.items.length"></Badge>
                </div>
              </template>
            </Column>
            <Column>
              <template #body="{ data }">
                <ColumnItem
                  v-if="showRowItem(data.title, AssetParentRows.Value)"
                  class="text-right !text-base font-bold text-current"
                  :value="currencyFormat.format(data.value)"
                />
              </template>
            </Column>
            <Column>
              <template #body="{ data }">
                <ColumnItem
                  v-if="showRowItem(data.title, AssetParentRows.Borrowed)"
                  class="text-right !text-base font-bold text-current"
                  :value="currencyFormat.format(data.financed)"
                />
              </template>
            </Column>
            <Column>
              <template #body="{ data }">
                <ColumnItem
                  v-if="showRowItem(data.title, AssetParentRows.Owing)"
                  class="text-right !text-base font-bold text-current"
                  :value="currencyFormat.format(data.owing)"
                />
              </template>
            </Column>
            <template #expansion="item">
              <DataTable :value="item.data.items">
                <Column header="Details" class="w-1/6">
                  <template #body="{ data }">
                    <ColumnItem :value="data.kind.name" />
                    <ColumnItem
                      v-if="data.address && showChildRowItem(item.data.title, data.kind.id, AssetRows.Address)"
                      :value="data.address"
                    />
                    <ColumnItem
                      v-if="showChildRowItem(item.data.title, data.kind.id, AssetRows.Make)"
                      :value="`${data.yearOfManufacture} ${data.make} ${data.model} ${data.descriptionOther}`"
                    />
                    <ColumnItem
                      v-if="showChildRowItem(item.data.title, data.kind.id, LiabilityRows.FinancialInstitution)"
                      class="font-bold"
                      :value="data.financialInstitution"
                    />
                    <ColumnItem
                      v-if="showChildRowItem(item.data.title, data.kind.id, LiabilityRows.OtherInstitution)"
                      :value="data.otherInstitution"
                    />
                  </template>
                </Column>
                <Column header="Owners" class="w-1/6">
                  <template #body="{ data }">
                    <ColumnItem v-for="owner in data.owners" :key="owner.id" :value="owner.fullname" />
                  </template>
                </Column>
                <Column
                  :header="`${
                    [AssetParent.Cards, AssetParent.OtherLoans, AssetParent.OtherLiabilities].includes(item.data.title)
                      ? ''
                      : 'Asset Value'
                  }`"
                  class="w-1/6"
                  :pt="{
                    headerContent: { class: 'justify-end' },
                  }"
                >
                  <template #body="{ data }">
                    <ColumnItem
                      v-if="showChildRowItem(item.data.title, data.kind.id, AssetRows.AssetValue)"
                      class="text-right"
                      :value="data.value?.currency || data.amount?.currency"
                    />
                  </template>
                </Column>
                <Column
                  :header="`${
                    [AssetParent.CashInBank, AssetParent.Investments, AssetParent.OtherLiabilities].includes(
                      item.data.title
                    )
                      ? ''
                      : 'Amt Financed'
                  }`"
                  class="w-1/6"
                  :pt="{
                    headerContent: { class: 'justify-end' },
                  }"
                >
                  <template #body="{ data }">
                    <ColumnItem
                      v-if="showChildRowItem(item.data.title, data.kind.id, LiabilityRows.AmountFinanced)"
                      class="text-right"
                      :value="data.amountFinanced.currency"
                    />
                  </template>
                </Column>
                <Column
                  :header="`${[AssetParent.CashInBank].includes(item.data.title) ? '' : 'Amt Owing'}`"
                  class="w-1/6"
                  :pt="{
                    headerContent: { class: 'justify-end' },
                  }"
                >
                  <template #body="{ data }">
                    <ColumnItem
                      v-if="showChildRowItem(item.data.title, data.kind.id, LiabilityRows.AmountOwing)"
                      class="text-right"
                      :value="data.amountOwing.currency"
                    />
                  </template>
                </Column>
                <Column
                  :header="`${[AssetParent.CashInBank].includes(item.data.title) ? '' : 'Monthly Exp'}`"
                  class="w-1/6"
                  :pt="{
                    headerContent: { class: 'justify-end' },
                  }"
                >
                  <template #body="{ data }">
                    <ColumnItem
                      v-if="showChildRowItem(item.data.title, data.kind.id, ExpenseRows.Total)"
                      class="text-right"
                      :value="data.monthlyExpense?.currency || data.amount?.currency"
                    />
                  </template>
                </Column>
                <Column :header="`${[AssetParent.CashInBank].includes(item.data.title) ? '' : 'TBPO'}`" class="w-1/6">
                  <template #body="{ data }">
                    <Checkbox
                      v-if="showChildRowItem(item.data.title, data.kind.id, LiabilityRows.ToBePaidOut)"
                      :model-value="checkPaidOut(data.liabilities)"
                      :binary="true"
                      disabled
                    />
                  </template>
                </Column>
              </DataTable>
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </div>
</template>
