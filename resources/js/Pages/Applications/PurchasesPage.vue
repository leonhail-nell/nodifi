<script setup lang="ts">
import { ApplicationActions, ColumnItem, GridItem, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages, PurchaseDetails, PurchaseRows } from '@/Constants';
import { PurchaseConfiguration } from '@/Constants/Applications/purchase';
import { type KeyOfPurchaseConfiguration } from '@/Types';
import { Head } from '@inertiajs/vue3';
import Chip from 'primevue/chip';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { ref } from 'vue';

const props = defineProps<{
  purchases: App.Data.Applications.PurchaseData[];
  application: App.Data.Applications.ApplicationData;
}>();

const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

const expandedRows = ref([]);

const showRowItem = (kind: KeyOfPurchaseConfiguration, item: string) => {
  const configObj = PurchaseConfiguration[kind];
  const config: string[] = configObj?.rows || [];

  return config.includes(item);
};

const showDetailItem = (kind: KeyOfPurchaseConfiguration, item: string) => {
  const configObj = PurchaseConfiguration[kind];
  const config: string[] = (configObj?.details as string[]) || [];

  return config.includes(item);
};
</script>

<template>
  <div>
    <Head :title="ApplicationPages.Purchases" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="My App" :sub-page="application.name">
        <template #actions>
          <ApplicationActions :guid="application.guid" />
        </template>
      </Title>

      <div class="col-span-12 mb-8 flex flex-col rounded-md bg-white p-6 pb-12 drop-shadow-md">
        <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

        <div class="col-span-4 mt-6">
          <DataTable v-model:expandedRows="expandedRows" :value="purchases" data-key="id">
            <template #empty>
              <div class="flex justify-center">
                <Chip label="No purchases found" />
              </div>
            </template>
            <Column expander />
            <Column header="Type" style="min-width: 200px">
              <template #body="{ data }">
                <ColumnItem :value="data.kind?.name" />
              </template>
            </Column>
            <Column header="Condition">
              <template #body="{ data }">
                <ColumnItem v-if="showRowItem(data.kind?.id, PurchaseRows.Condition)" :value="data.condition" />
              </template>
            </Column>
            <Column header="Description">
              <template #body="{ data }">
                <ColumnItem
                  v-if="showRowItem(data.kind?.id, PurchaseRows.Description)"
                  :value="`${data.yearOfManufacture} ${data.make} ${data.model} ${data.variant}`"
                />
              </template>
            </Column>
            <Column>
              <template #header>
                <p class="w-full !text-right text-base font-bold text-current">Purchase Price</p>
              </template>
              <template #body="{ data }">
                <ColumnItem :value="data.purchasePrice.currency" class="text-right" />
              </template>
            </Column>
            <Column>
              <template #header>
                <p class="w-full !text-right text-base font-bold text-current">Required Loan Amount</p>
              </template>
              <template #body="{ data }">
                <ColumnItem :value="data.requiredLoanAmount.currency" class="text-right" />
              </template>
            </Column>
            <template #expansion="purchase">
              <div>
                <h2 class="text-2xl font-bold">Security Details</h2>

                <div class="mb-10 mt-4 grid grid-cols-4 gap-6">
                  <GridItem title="Type" :value="purchase.data.kind?.name" />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Condition)"
                    title="Condition"
                    :value="purchase.data.condition"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.VendorKnown)"
                    title="Vendor Found"
                    :value="purchase.data.vendorKnown"
                  />
                  <GridItem
                    v-if="
                      showDetailItem(purchase.data.kind?.id, PurchaseDetails.VendorName) &&
                      purchase.data.vendorKnown === 'Yes'
                    "
                    title="Vendor Name"
                    :value="purchase.data.vendorName"
                  />
                  <GridItem
                    v-if="
                      showDetailItem(purchase.data.kind?.id, PurchaseDetails.VendorPhone) &&
                      purchase.data.vendorKnown === 'Yes'
                    "
                    title="Vendor Phone"
                    :value="purchase.data.vendorPhone"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Nvic)"
                    title="NVIC"
                    :value="purchase.data.nvic"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.YearOfManufacture)"
                    title="Year of Manufacture"
                    :value="purchase.data.yearOfManufacture"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Make)"
                    title="Make"
                    :value="purchase.data.make"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Model)"
                    title="Model"
                    :value="purchase.data.model"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Variant)"
                    title="Variant"
                    :value="purchase.data.variant"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.PurchasePrice)"
                    title="Purchase Price"
                    :value="purchase.data.purchasePrice.currency"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.CashDeposit)"
                    title="Cash Deposit"
                    :value="purchase.data.cashDeposit.currency"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.TradeInAmount)"
                    title="Trade in amount"
                    :value="purchase.data.tradeInAmount.currency"
                  />
                  <GridItem
                    v-if="
                      showDetailItem(purchase.data.kind?.id, PurchaseDetails.TradeInDescription) &&
                      purchase.data.tradeInAmount.value > 0
                    "
                    title="Trade Description"
                    :value="purchase.data.tradeInDescription"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.PayoutAmount)"
                    title="Payout Amount"
                    :value="purchase.data.payoutAmount.currency"
                  />
                  <GridItem
                    v-if="
                      showDetailItem(purchase.data.kind?.id, PurchaseDetails.PayoutTo) &&
                      purchase.data.payoutTo.value > 0
                    "
                    title="Payout To"
                    :value="purchase.data.payoutTo"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.RequiredLoanAmount)"
                    title="Required Loan Amount"
                    :value="purchase.data.requiredLoanAmount.currency"
                  />
                </div>

                <h2 class="text-2xl font-bold">Additional Details</h2>

                <div class="mt-4 grid grid-cols-4 gap-6">
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Vin)"
                    title="Vin"
                    :value="purchase.data.vin || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Hin)"
                    title="Hin"
                    :value="purchase.data.hin || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.SerialNumber)"
                    title="Serial Number"
                    :value="purchase.data.serialNumber"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.EngineNumber)"
                    title="Engine Number"
                    :value="purchase.data.engineNumber || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.BuildDate)"
                    title="Build Date"
                    :value="purchase.data.buildDate || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.RegistrationNumber)"
                    title="Registration Number"
                    :value="purchase.data.registrationNumber || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.RegistrationState)"
                    title="Registration State"
                    :value="purchase.data.registrationState || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.ComplianceDate)"
                    title="Compliance Date"
                    :value="purchase.data.complianceDate || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Colour)"
                    title="Colour"
                    :value="purchase.data.colour || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Hours)"
                    title="Hours"
                    :value="purchase.data.hours || '-'"
                  />
                  <GridItem
                    v-if="showDetailItem(purchase.data.kind?.id, PurchaseDetails.Odometer)"
                    title="Odometer"
                    :value="purchase.data.odometer || '-'"
                  />
                </div>
              </div>
            </template>
          </DataTable>
        </div>
      </div>
    </div>
  </div>
</template>
