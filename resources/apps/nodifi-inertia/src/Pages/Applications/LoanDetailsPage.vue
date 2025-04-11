<script setup lang="ts">
  import { ApplicationActions, GridItem, Logo, PageContainer, ReactWrapper, Tabs, Title } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import {
    ApplicationPages,
    EnablementIndividualApplicationType,
    FeesAndInsuranceRows,
    LoanDetailsConfiguration,
    LoanRows,
    RequirementRows,
  } from '@/Constants';
  import { type LogoType } from '@/Services/logo';
  import { type KeyOfLoanDetailsConfiguration } from '@/Types';
  import { Head, router } from '@inertiajs/vue3';
  import { NodifiEnumValuesAppLoanType, type TypeOfNodifiEnumValuesAppLoanType } from '@nodifi/types';
  import { EmbeddedLoanDetailsDrawer, IndividualDetails } from '@nodifi/ui';
  import { route } from 'momentum-trail';
  import Button from 'primevue/button';
  import Column from 'primevue/column';
  import DataTable from 'primevue/datatable';
  import { computed, ref, toRefs } from 'vue';

  const props = defineProps<{
    token: string;
    application: App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData;
      people: Array<App.Data.Applications.PersonData>;
    };
  }>();

  const showDetailsForm = ref(false);

  const { application } = toRefs(props);

  const { applicationTabs, selectedTab } = useApplicationTabs(application.value);

  const handleClickLoanCalculator = () => {
    return router.visit(route('inertia.applications.amortisation-calculator', application.value.guid));
  };

  const showRowItem = (key: KeyOfLoanDetailsConfiguration | null, item: string) => {
    if (!key) return false;

    const configObj = LoanDetailsConfiguration[key];
    const config: string[] = configObj?.rows || [];

    return config.includes(item);
  };

  const Requirements = computed(() => [
    ...(showRowItem(application.value.type, LoanRows.SaleType)
      ? [
          {
            title: RequirementRows.SaleType,
            value: application.value.loan.saleType,
          },
        ]
      : []),
    ...(showRowItem(application.value.type, LoanRows.PurchasePrice)
      ? [
          {
            title: RequirementRows.PurchasePrice,
            value: application.value.loan.purchasePrice?.currency,
          },
        ]
      : []),
    ...(showRowItem(application.value.type, LoanRows.Deposit)
      ? [
          {
            title: RequirementRows.Deposit,
            value: application.value.loan.cashDeposit?.currency,
          },
        ]
      : []),
    ...(showRowItem(application.value.type, LoanRows.TradeInAmount)
      ? [
          {
            title: RequirementRows.TradeInAmount,
            value: application.value.loan.tradeInAmount?.currency,
          },
        ]
      : []),
    ...(showRowItem(application.value.type, LoanRows.PayoutAmount)
      ? [
          {
            title: RequirementRows.PayoutAmount,
            value: application.value.loan.payoutAmount?.currency,
          },
        ]
      : []),
    {
      title: RequirementRows.RequiredLoanAmount,
      value: application.value.loan.requiredLoanAmount?.currency,
    },
  ]);

  const FeesAndInsurance = computed(() => [
    {
      title: FeesAndInsuranceRows.OriginationFee,
      value: application.value.loan.originationFee?.currency,
    },
    {
      title: FeesAndInsuranceRows.EstablishmentFee,
      value: application.value.loan.establishmentFee?.currency,
    },
    {
      title: FeesAndInsuranceRows.RiskFee,
      value: application.value.loan.riskFee?.currency,
    },
    ...(showRowItem(application.value.type, LoanRows.PPSRFee)
      ? [
          {
            title: FeesAndInsuranceRows.PPSRFee,
            value: application.value.loan.ppsrFee?.currency,
          },
        ]
      : []),
    {
      title: FeesAndInsuranceRows.TotalBankFees,
      value: application.value.loan.totalBankFees?.currency,
    },
  ]);

  const LoanDetails = computed(() => ({
    [NodifiEnumValuesAppLoanType.CommercialAsset]: application.value.loan.saleType,
    [NodifiEnumValuesAppLoanType.ConsumerAsset]: application.value.loan.saleType,
    [NodifiEnumValuesAppLoanType.BusinessFunding]: null,
    [NodifiEnumValuesAppLoanType.PersonalLoan]: application.value.loan.personalLoanReason,
    [NodifiEnumValuesAppLoanType.CommercialLending]: null,
  }));

  const LoanAmount = computed(() => ({
    [NodifiEnumValuesAppLoanType.CommercialAsset]: application.value.loan.requiredLoanAmount?.currency,
    [NodifiEnumValuesAppLoanType.ConsumerAsset]: application.value.loan.requiredLoanAmount?.currency,
    [NodifiEnumValuesAppLoanType.BusinessFunding]: application.value.loan.requiredLoanAmount?.currency,
    [NodifiEnumValuesAppLoanType.PersonalLoan]: application.value.loan.requiredLoanAmount?.currency,
    [NodifiEnumValuesAppLoanType.CommercialLending]: null,
  }));

  const onCloseLoanDetails = () => {
    showDetailsForm.value = false;
  };
</script>

<template>
  <Head :title="ApplicationPages.LoanDetails" />

  <PageContainer>
    <Title
      :page="ApplicationPages.MyApp"
      :sub-page="application.name"
    >
      <template #actions>
        <ApplicationActions :application="application" />
      </template>
    </Title>

    <div v-if="showDetailsForm">
      <ReactWrapper
        :component="EmbeddedLoanDetailsDrawer"
        class="relative max-h-0 overflow-hidden"
        :token="token"
        :data="{
          application: application.guid,
          isOpen: showDetailsForm,
          onClose: onCloseLoanDetails,
          onSave: () => router.reload(),
        }"
      />
    </div>

    <ReactWrapper
      :component="IndividualDetails"
      :class="{
        'mb-6 table min-h-10': !!application.applicationType
          ? EnablementIndividualApplicationType.includes(application.applicationType)
          : false,
      }"
      :token="token"
      :full-page="false"
      :data="{
        application: application.guid,
        applicantType: application.applicantType,
      }"
    />

    <Tabs
      :tabs="applicationTabs"
      :selected="selectedTab?.label"
    />

    <div class="grid grid-cols-2 gap-5 md:grid-cols-3">
      <div class="flex items-center justify-between rounded-md border border-gray-200 p-4">
        <div class="flex flex-col text-primary-500">
          <p class="text-lg font-bold leading-3">{{ application.type }}</p>
          <p
            v-if="application.type && LoanDetails[application.type as TypeOfNodifiEnumValuesAppLoanType]"
            class="text-lg font-bold"
          >
            {{ LoanDetails[application.type as TypeOfNodifiEnumValuesAppLoanType] }}
          </p>
        </div>
        <p
          v-if="application.type && LoanAmount[application.type as TypeOfNodifiEnumValuesAppLoanType]"
          class="text-3xl font-bold"
        >
          {{ LoanAmount[application.type as TypeOfNodifiEnumValuesAppLoanType] }}
        </p>
      </div>
      <div class="flex items-center justify-between rounded-md border border-gray-200 p-4">
        <Logo
          :key="application.loan.lender?.slug"
          v-if="application.loan.lender?.slug"
          :logo="application.loan.lender?.slug as LogoType"
          class="mb-2 w-1/4"
        />
        <div class="flex flex-col text-right">
          <p
            v-if="application.loan.lenderReference"
            class="text-xl font-bold text-primary-500"
          >
            {{ application.loan.lenderReference }}
          </p>
          <p
            v-if="application.loan.actualCustomerRate"
            class="text-3xl font-bold"
          >
            {{ Number(application.loan.actualCustomerRate).toFixed(2) }}%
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
        <div
          v-if="application.loan.actualTermMonths"
          class="flex flex-col"
        >
          <p class="text-lg font-bold text-primary-500">Loan Term</p>
          <p class="text-xl font-bold">{{ application.loan.actualTermMonths }} months</p>
        </div>
        <div
          v-if="showRowItem(application.type, LoanRows.Balloon)"
          class="flex flex-col"
        >
          <p class="text-lg font-bold text-primary-500">Balloon</p>
          <p class="text-xl font-bold">{{ application.loan.actualBalloon?.currency }}</p>
        </div>
      </div>
    </div>

    <div class="mt-10">
      <div class="flex w-full flex-row justify-between">
        <div>
          <div class="flex flex-col gap-2">
            <p class="text-3xl font-bold">Loan Specific Details</p>

            <div class="flex flex-row gap-2">
              <Button
                label="Edit"
                @click="showDetailsForm = true"
              />

              <Button
                label="Loan Calculator"
                @click="handleClickLoanCalculator"
              />
            </div>
          </div>
        </div>

        <div class="flex w-1/6 flex-col rounded-md border border-gray-200 p-4 text-right">
          <p class="text-lg text-gray-400">Total Commissions</p>
          <p class="text-lg font-bold">{{ application.loan.totalCommissions?.currency }}</p>
        </div>
      </div>

      <div class="mt-8 grid grid-cols-3 gap-6 md:grid-cols-6">
        <GridItem
          title="Lender"
          :value="application.loan.lender?.name"
        />
        <GridItem
          title="Loan Reference"
          :value="application.loan.lenderReference || '-'"
        />
        <GridItem
          title="Finance for Business Purpose"
          :value="application.loan.financeForBusiness ? 'Yes' : 'No'"
        />
        <GridItem
          title="Loan Type"
          :value="application.loan.loanType ?? ''"
        />
        <GridItem
          v-if="showRowItem(application.type, LoanRows.LoanReason)"
          title="Personal Loan Reason"
          :value="application.loan.personalLoanReason || '-'"
        />
        <GridItem
          title="Loan Term"
          :value="application.loan.actualTermMonths ? application.loan.actualTermMonths + ' months' : '-'"
        />
        <GridItem
          v-if="showRowItem(application.type, LoanRows.Balloon)"
          title="Balloon"
          :value="application.loan.actualBalloon?.currency || '-'"
        />
        <GridItem
          title="Loan Rate"
          :value="Number(application.loan.actualCustomerRate).toFixed(2) + '%' || '-'"
        />
        <GridItem
          title="Base Rate"
          :value="Number(application.loan.actualBaseRate).toFixed(2) + '%' || '-'"
        />
        <GridItem
          title="Brokerage Inc Gst"
          :value="application.loan.actualBrokerCommission?.currency"
        />
        <GridItem
          title=""
          class="col-span-1"
        />
        <GridItem
          title=""
          class="col-span-2"
        />
        <GridItem
          title="Payment Frequency"
          :value="application.loan.actualPaymentFrequency || '-'"
        />
        <GridItem
          v-if="showRowItem(application.type, LoanRows.PaymentTerms)"
          title="Payment Terms"
          :value="application.loan.actualPaymentTerms || '-'"
        />
        <GridItem
          title="Regular Monthly Payment (AKF)"
          :value="application.loan.actualMonthlyPayments?.currency"
        />
        <GridItem
          title="Monthly Account Keeping Fees (AKF)"
          :value="application.loan.actualAccountFee?.currency"
        />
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
          <Column
            header="Requirements"
            field="title"
          />
          <Column
            field="value"
            class="!text-right"
          />
        </DataTable>
        <DataTable :value="FeesAndInsurance">
          <Column
            header="Fees and Insurance"
            field="title"
          />
          <Column
            field="value"
            class="!text-right"
          />
        </DataTable>
      </div>
    </div>
  </PageContainer>
</template>
