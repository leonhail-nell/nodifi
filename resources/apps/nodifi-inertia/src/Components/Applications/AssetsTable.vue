<script setup lang="ts">
import { ColumnItem } from '@/Components';
import { AssetParent, AssetParentRows, AssetRows, AssetsConfiguration, ExpenseRows, LiabilityRows } from '@/Constants';
import { type ApplicationData, type PersonData } from '@/Pages/Applications/AssetsPage.vue';
import { currencyFormat } from '@/Services/currency';
import { parseAssetsData } from '@/Services/data';
import { type ApplicationConfiguration, type KeyOfAssetsConfiguration } from '@/Types';
import Badge from 'primevue/badge';
import Checkbox from 'primevue/checkbox';
import Chip from 'primevue/chip';
import Column from 'primevue/column';
import ColumnGroup from 'primevue/columngroup';
import DataTable from 'primevue/datatable';
import Row from 'primevue/row';
import { ref } from 'vue';

const expandedRows = ref([]);

defineProps<{
  person: PersonData | ApplicationData;
}>();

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
  <DataTable
    v-model:expanded-rows="expandedRows"
    :value="parseAssetsData(person).filter((data) => data.items.length > 0)"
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
                {{ person?.totalAssetValue.currency }}
              </p>
            </div>
          </template>
        </Column>
        <Column>
          <template #header>
            <div class="flex grow flex-col">
              <p class="text-right text-base font-bold text-current">Total Borrowed</p>
              <p class="text-right text-base font-bold text-current">
                {{ person?.totalBorrowed.currency }}
              </p>
            </div>
          </template>
        </Column>
        <Column>
          <template #header>
            <div class="flex grow flex-col">
              <p class="text-right text-base font-bold text-current">Total Owing</p>
              <p class="text-right text-base font-bold text-current">
                {{ person?.totalOwing.currency }}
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
              :value="data.liabilities?.length ? data.liabilities[0]?.financialInstitution : data.financialInstitution"
            />
            <ColumnItem
              v-if="showChildRowItem(item.data.title, data.kind.id, LiabilityRows.OtherInstitution)"
              class="font-bold"
              :value="data.liabilities?.length ? data.liabilities[0]?.otherInstitution : data.otherInstitution"
            />
          </template>
        </Column>
        <Column header="Owners" class="w-1/6">
          <template #body="{ data }">
            <ColumnItem v-for="owner in data.people" :key="owner.id" :value="owner.fullname" />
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
            [
              AssetParent.Cards,
              AssetParent.CashInBank,
              AssetParent.OtherLiabilities,
              AssetParent.HomeContents,
            ].includes(item.data.title)
              ? ''
              : 'Amt Financed'
          }`"
          v-if="![AssetParent.Cards].includes(item.data.title)"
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
          v-else
          :header="`${[AssetParent.Cards].includes(item.data.title) ? 'Credit Limit' : ''}`"
          class="w-1/6"
          :pt="{
            headerContent: { class: 'justify-end' },
          }"
        >
          <template #body="{ data }">
            <ColumnItem
              v-if="showChildRowItem(item.data.title, data.kind.id, LiabilityRows.AmountFinanced)"
              class="text-right"
              :value="data.creditLimit?.currency"
            />
          </template>
        </Column>
        <Column
          :header="`${[AssetParent.CashInBank, AssetParent.HomeContents].includes(item.data.title) ? '' : 'Amt Owing'}`"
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
          :header="`${
            [AssetParent.CashInBank, AssetParent.HomeContents].includes(item.data.title) ? '' : 'Monthly Exp'
          }`"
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
        <Column
          :header="`${[AssetParent.CashInBank, AssetParent.HomeContents].includes(item.data.title) ? '' : 'TBPO'}`"
          class="w-1/6"
        >
          <template #body="{ data }">
            <Checkbox
              v-if="showChildRowItem(item.data.title, data.kind.id, LiabilityRows.ToBePaidOut)"
              :model-value="data.toBePaidOut"
              :binary="true"
              disabled
            />
          </template>
        </Column>
      </DataTable>
    </template>
  </DataTable>
</template>
