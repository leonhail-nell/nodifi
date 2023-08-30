<script setup lang="ts">
import { ApplicationActions, GridItem, Logo, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages, LoanDetailsConfiguration, LoanRows } from '@/Constants';
import { type LogoType } from '@/Services/logo';
import { type KeyOfLoanDetailsConfiguration } from '@/Types';
import { Head } from '@inertiajs/vue3';
import Divider from 'primevue/divider';

const props = defineProps<{
  application: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData;
  };
}>();

const { applicationTabs, selectedTab } = useApplicationTabs(props.application.guid);

const showRowItem = (key: KeyOfLoanDetailsConfiguration | null, item: string) => {
  if (!key) return false;

  const configObj = LoanDetailsConfiguration[key];
  const config: string[] = configObj?.rows || [];

  return config.includes(item);
};
</script>

<template>
  <div>
    <Head :title="ApplicationPages.LoanDetails" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="My App" :sub-page="application.name">
        <template #actions>
          <ApplicationActions />
        </template>
      </Title>

      <div class="col-span-12 mb-8 flex flex-col rounded-md bg-white p-6 pb-12 drop-shadow-md">
        <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

        <div class="grid grid-cols-12 gap-5">
          <div class="col-span-12 rounded-md border border-gray-200 py-8 text-center md:col-span-4">
            <p class="text-2xl font-bold">{{ application.type }}</p>
            <p class="text-2xl font-bold">{{ application.loan.saleType }}</p>
            <p class="text-2xl font-bold">{{ application.loan.purchasePrice?.currency }}</p>
          </div>
          <div class="col-span-12 rounded-md border border-gray-200 py-8 text-center md:col-span-4">
            <Logo
              v-if="application.loan.lender?.slug"
              :logo="application.loan.lender?.slug as LogoType"
              class="mb-2 w-2/6"
            />
            <p v-if="application.loan.lenderReference" class="text-2xl font-bold">
              {{ application.loan.lenderReference }}
            </p>
            <p v-if="application.loan.actualCustomerRate" class="text-2xl font-bold">
              {{ application.loan.actualCustomerRate }}%
            </p>
          </div>
          <div class="col-span-12 rounded-md border border-gray-200 py-8 text-center md:col-span-4">
            <p class="text-2xl font-bold">{{ application.loan.actualMonthlyPayments?.currency }} /mth</p>
            <p class="text-2xl font-bold">{{ application.loan.actualTermMonths }} months</p>
            <p v-if="showRowItem(application.type, LoanRows.Balloon)" class="text-2xl font-bold">
              <span class="text-lg font-light italic">Balloon: </span>{{ application.loan.actualBalloon?.currency }}
            </p>
          </div>
        </div>

        <div class="mt-10 flex justify-between">
          <div class="flex-1">
            <div class="flex w-full flex-row justify-between">
              <p class="text-3xl font-bold">Loan Specific Details</p>
              <div class="flex flex-col rounded-md border border-gray-200 p-4 text-right">
                <p class="text-lg">Total Commissions</p>
                <p class="text-lg font-bold">{{ application.loan.actualBrokerCommission?.currency }}</p>
              </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
              <GridItem title="Lender" :value="application.loan.lender?.name" />
              <GridItem title="Loan Reference" :value="application.loan.lenderReference || '-'" />

              <GridItem title="" class="col-span-2" />

              <GridItem
                title="Finance for Business Purpose"
                :value="application.loan.financeForBusiness ? 'Yes' : 'No'"
              />
              <GridItem title="Loan Type" :value="application.loan.loanType" />

              <GridItem title="" class="col-span-2" />

              <GridItem
                v-if="showRowItem(application.type, LoanRows.LoanReason)"
                title="Personal Loan Reason"
                :value="application.loan.personalLoanReason || '-'"
              />

              <GridItem title="" class="col-span-2" />

              <GridItem title="Loan Term" :value="application.loan.actualTermMonths || '-'" />
              <GridItem
                v-if="showRowItem(application.type, LoanRows.Balloon)"
                title="Balloon"
                :value="application.loan.actualBalloon?.currency || '-'"
              />

              <GridItem title="" class="col-span-2" />

              <GridItem title="Loan Rate" :value="application.loan.actualCustomerRate || '-'" />
              <GridItem title="Base Rate" :value="application.loan.actualBaseRate || '-'" />

              <GridItem title="" class="col-span-2" />

              <GridItem title="Brokerage Inc Gst" :value="application.loan.actualBrokerCommission?.currency" />
              <GridItem title="Brokerage Financed" :value="application.loan.actualBrokerFee?.currency" />
              <GridItem title="" class="col-span-2" />
              <GridItem title="Payment Frequency" :value="application.loan.actualPaymentFrequency || '-'" />
              <GridItem
                v-if="showRowItem(application.type, LoanRows.PaymentTerms)"
                title="Payment Terms"
                :value="application.loan.actualPaymentTerms || '-'"
              />

              <GridItem title="" class="col-span-2" />

              <GridItem title="Regular Monthly Payment inc" :value="application.loan.actualMonthlyPayments?.currency" />
              <GridItem
                title="Monthly Account Keeping Fees (AKF)"
                :value="application.loan.actualAccountFee?.currency"
              />
            </div>
          </div>
          <div class="flex-2 hidden px-6 md:flex">
            <Divider layout="vertical" />
          </div>
          <div class="flex-1">
            <div class="flex w-full flex-row justify-between">
              <p class="text-3xl font-bold">Funding Position</p>
              <div class="flex flex-col rounded-md border border-gray-200 p-4 text-right">
                <p class="text-lg">Total Amount Financed</p>
                <p class="text-lg font-bold">{{ application.loan.actualTotalAmountFinanced?.currency }}</p>
              </div>
            </div>

            <div class="my-8 grid grid-cols-1 gap-6 md:grid-cols-2">
              <GridItem title="Sale Type" :value="application.loan.saleType as string" />
              <GridItem
                v-if="showRowItem(application.type, LoanRows.PurchasePrice)"
                title="Purchase Price"
                :value="application.loan.purchasePrice?.currency"
                class="text-right"
              />
              <GridItem
                v-if="showRowItem(application.type, LoanRows.Deposit)"
                title="Deposit"
                :value="application.loan.cashDeposit?.currency"
                class="col-span-2 text-right"
              />
              <GridItem
                v-if="showRowItem(application.type, LoanRows.TradeInAmount)"
                title="Trade In Amount"
                :value="application.loan.tradeInAmount?.currency"
                class="col-span-2 text-right"
              />
              <GridItem
                v-if="showRowItem(application.type, LoanRows.PayoutAmount)"
                title="Payout Amount"
                :value="application.loan.payoutAmount?.currency"
                class="col-span-2 text-right"
              />
              <GridItem
                v-if="showRowItem(application.type, LoanRows.RequiredLoanAmount)"
                title="Required Loan Amount"
                :value="application.loan.requiredLoanAmount?.currency"
                class="col-span-2 text-right"
              />
              <GridItem
                title="Origination Fee"
                :value="application.loan.originationFee?.currency"
                class="col-span-2 text-right"
              />
              <GridItem
                title="Establishment Fee"
                :value="application.loan.establishmentFee?.currency"
                class="col-span-2 text-right"
              />
              <GridItem title="Risk Fee" :value="application.loan.riskFee?.currency" class="col-span-2 text-right" />
              <GridItem
                v-if="showRowItem(application.type, LoanRows.PPSRFee)"
                title="PPSR Fee"
                :value="application.loan.ppsrFee?.currency"
                class="col-span-2 text-right"
              />
              <GridItem
                title="Total Bank Fees"
                :value="application.loan.totalBankFees?.currency"
                class="col-span-2 text-right"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
