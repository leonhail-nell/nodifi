<script setup lang="ts">
import { ApplicationActions, GridItem, Logo, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import {
  ApplicationPages,
  FeesAndInsuranceRows,
  LoanDetailsConfiguration,
  LoanRows,
  RequirementRows,
} from '@/Constants';
import { type LogoType } from '@/Services/logo';
import { NodifiEnumValuesAppLoanType, type KeyOfLoanDetailsConfiguration } from '@/Types';
import { Head } from '@inertiajs/vue3';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { computed } from 'vue';

const props = defineProps<{
  application: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData;
  };
}>();

const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

const showRowItem = (key: KeyOfLoanDetailsConfiguration | null, item: string) => {
  if (!key) return false;

  const configObj = LoanDetailsConfiguration[key];
  const config: string[] = configObj?.rows || [];

  return config.includes(item);
};

const Requirements = computed(() => [
  ...(showRowItem(props.application.type, LoanRows.SaleType)
    ? [
        {
          title: RequirementRows.SaleType,
          value: props.application.loan.saleType,
        },
      ]
    : []),
  ...(showRowItem(props.application.type, LoanRows.PurchasePrice)
    ? [
        {
          title: RequirementRows.PurchasePrice,
          value: props.application.loan.purchasePrice?.currency,
        },
      ]
    : []),
  ...(showRowItem(props.application.type, LoanRows.Deposit)
    ? [
        {
          title: RequirementRows.Deposit,
          value: props.application.loan.cashDeposit?.currency,
        },
      ]
    : []),
  ...(showRowItem(props.application.type, LoanRows.TradeInAmount)
    ? [
        {
          title: RequirementRows.TradeInAmount,
          value: props.application.loan.tradeInAmount?.currency,
        },
      ]
    : []),
  ...(showRowItem(props.application.type, LoanRows.PayoutAmount)
    ? [
        {
          title: RequirementRows.PayoutAmount,
          value: props.application.loan.payoutAmount?.currency,
        },
      ]
    : []),
  {
    title: RequirementRows.RequiredLoanAmount,
    value: props.application.loan.requiredLoanAmount?.currency,
  },
]);

const FeesAndInsurance = computed(() => [
  {
    title: FeesAndInsuranceRows.OriginationFee,
    value: props.application.loan.originationFee?.currency,
  },
  {
    title: FeesAndInsuranceRows.EstablishmentFee,
    value: props.application.loan.establishmentFee?.currency,
  },
  {
    title: FeesAndInsuranceRows.RiskFee,
    value: props.application.loan.riskFee?.currency,
  },
  ...(showRowItem(props.application.type, LoanRows.PPSRFee)
    ? [
        {
          title: FeesAndInsuranceRows.PPSRFee,
          value: props.application.loan.ppsrFee?.currency,
        },
      ]
    : []),
  {
    title: FeesAndInsuranceRows.TotalBankFees,
    value: props.application.loan.totalBankFees?.currency,
  },
]);
</script>

<template>
  <div>
    <Head :title="ApplicationPages.LoanDetails" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="My App" :sub-page="application.name">
        <template #actions>
          <ApplicationActions :guid="application.guid" />
        </template>
      </Title>

      <div class="col-span-12 mb-8 flex flex-col rounded-md bg-white p-6 pb-12 drop-shadow-md">
        <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
          <div class="flex items-center justify-between rounded-md border border-gray-200 p-4">
            <div class="flex flex-col text-primary-500">
              <p class="text-lg font-bold leading-3">{{ application.type }}</p>
              <p
                v-if="
                  application.type === NodifiEnumValuesAppLoanType.CommercialAsset ||
                  application.type === NodifiEnumValuesAppLoanType.ConsumerAsset
                "
                class="text-lg font-bold"
              >
                {{ application.loan.saleType }}
              </p>
              <p v-if="application.type === NodifiEnumValuesAppLoanType.PersonalLoan" class="text-lg font-bold">
                {{ application.loan.personalLoanReason }}
              </p>
            </div>
            <p v-if="application.type !== NodifiEnumValuesAppLoanType.PersonalLoan" class="text-3xl font-bold">
              {{ application.loan.purchasePrice?.currency }}
            </p>
            <p v-else class="text-3xl font-bold">{{ application.loan.requiredLoanAmount?.currency }}</p>
          </div>
          <div class="flex items-center justify-between rounded-md border border-gray-200 p-4">
            <Logo
              v-if="application.loan.lender?.slug"
              :logo="application.loan.lender?.slug as LogoType"
              class="mb-2 w-1/4"
            />
            <div class="flex flex-col text-right">
              <p v-if="application.loan.lenderReference" class="text-xl font-bold text-primary-500">
                {{ application.loan.lenderReference }}
              </p>
              <p v-if="application.loan.actualCustomerRate" class="text-3xl font-bold">
                {{ application.loan.actualCustomerRate }}
              </p>
            </div>
          </div>
          <div
            :class="showRowItem(application.type, LoanRows.Balloon) ? 'md:grid-cols-3' : 'md:grid-cols-2'"
            class="grid grid-cols-1 gap-2 rounded-md border border-gray-200 p-4"
          >
            <div class="flex flex-col">
              <p class="text-lg font-bold text-primary-500">Monthly Payment</p>
              <p class="text-xl font-bold">{{ application.loan.actualMonthlyPayments?.currency }} /mth</p>
            </div>
            <div v-if="application.loan.actualTermMonths" class="flex flex-col">
              <p class="text-lg font-bold text-primary-500">Loan Term</p>
              <p class="text-xl font-bold">{{ application.loan.actualTermMonths }}</p>
            </div>
            <div v-if="showRowItem(application.type, LoanRows.Balloon)" class="flex flex-col">
              <p class="text-lg font-bold text-primary-500">Balloon</p>
              <p class="text-xl font-bold">{{ application.loan.actualBalloon?.currency }}</p>
            </div>
          </div>
        </div>

        <div class="mt-10">
          <div class="flex w-full flex-row justify-between">
            <p class="text-3xl font-bold">Loan Specific Details</p>
            <div class="flex w-1/6 flex-col rounded-md border border-gray-200 p-4 text-right">
              <p class="text-lg text-gray-400">Total Commissions</p>
              <p class="text-lg font-bold">{{ application.loan.actualBrokerCommission?.currency }}</p>
            </div>
          </div>

          <div class="mt-8 grid grid-cols-3 gap-6 md:grid-cols-6">
            <GridItem title="Lender" :value="application.loan.lender?.name" />
            <GridItem title="Loan Reference" :value="application.loan.lenderReference || '-'" />
            <GridItem
              title="Finance for Business Purpose"
              :value="application.loan.financeForBusiness ? 'Yes' : 'No'"
            />
            <GridItem title="Loan Type" :value="application.loan.loanType" />
            <GridItem
              v-if="showRowItem(application.type, LoanRows.LoanReason)"
              title="Personal Loan Reason"
              :value="application.loan.personalLoanReason || '-'"
            />
            <GridItem title="Loan Term" :value="application.loan.actualTermMonths || '-'" />
            <GridItem
              v-if="showRowItem(application.type, LoanRows.Balloon)"
              title="Balloon"
              :value="application.loan.actualBalloon?.currency || '-'"
            />
            <GridItem title="Loan Rate" :value="application.loan.actualCustomerRate || '-'" />
            <GridItem title="Base Rate" :value="application.loan.actualBaseRate || '-'" />
            <GridItem title="Brokerage Inc Gst" :value="application.loan.actualBrokerCommission?.currency" />
            <GridItem title="Brokerage Financed" :value="application.loan.actualBrokerFee?.currency" />
            <GridItem title="" class="col-span-2" />
            <GridItem title="Payment Frequency" :value="application.loan.actualPaymentFrequency || '-'" />
            <GridItem
              v-if="showRowItem(application.type, LoanRows.PaymentTerms)"
              title="Payment Terms"
              :value="application.loan.actualPaymentTerms || '-'"
            />
            <GridItem title="Regular Monthly Payment inc" :value="application.loan.actualMonthlyPayments?.currency" />
            <GridItem title="Monthly Account Keeping Fees (AKF)" :value="application.loan.actualAccountFee?.currency" />
          </div>
        </div>

        <div class="mt-10">
          <div class="flex w-full flex-row justify-between">
            <p class="text-3xl font-bold">Funding Position</p>
            <div class="flex w-1/6 flex-col rounded-md border border-gray-200 p-4 text-right">
              <p class="text-lg text-gray-400">Total Amount Financed</p>
              <p class="text-lg font-bold">{{ application.loan.actualTotalAmountFinanced?.currency }}</p>
            </div>
          </div>

          <div class="my-8 grid grid-cols-1 gap-6 md:grid-cols-2">
            <DataTable :value="Requirements">
              <Column header="Requirements" field="title" />
              <Column field="value" class="!text-right" />
            </DataTable>
            <DataTable :value="FeesAndInsurance">
              <Column header="Fees and Insurance" field="title" />
              <Column field="value" class="!text-right" />
            </DataTable>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
