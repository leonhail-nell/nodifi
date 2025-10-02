<script setup lang="ts">
  import { ColumnItem, GridItem } from '@/Components';
  import { IncomeConfiguration, IncomeDetails, IncomeRows, IncomeSituations } from '@/Constants';
  import { convertMonthsToYearsAndMonths, formatDate } from '@/Services/string';
  import { type KeyOfIncomeConfiguration } from '@/Types';
  import { NodifiEnumKindsIncome } from '@nodifi/types';
  import Chip from 'primevue/chip';
  import Column from 'primevue/column';
  import DataTable from 'primevue/datatable';
  import { ref } from 'vue';

  const props = defineProps<{
    items: App.Data.Applications.IncomeData[];
  }>();

  const DEFAULT_INDEX = 0;

  const expandedRows = ref([]);

  const isPrevious =
    props.items[DEFAULT_INDEX]?.endDate && props.items[DEFAULT_INDEX]?.incomeSituation !== IncomeSituations.Current;

  const showRowItem = (key: KeyOfIncomeConfiguration, item: string) => {
    const configObj = IncomeConfiguration[key];
    const config: string[] = configObj?.rows || [];

    return config.includes(item);
  };

  const showDetailItem = (key: KeyOfIncomeConfiguration, item: string) => {
    const configObj = IncomeConfiguration[key];
    const config: string[] = (configObj?.details as string[]) || [];

    return config.includes(item);
  };
</script>

<template>
  <DataTable
    v-model:expanded-rows="expandedRows"
    :value="items"
    data-key="id"
  >
    <template #empty>
      <div class="flex justify-center">
        <Chip label="No employment history found" />
      </div>
    </template>

    <Column expander />
    <Column
      field="kind"
      header="Source"
      style="min-width: 200px"
    >
      <template #body="{ data }">
        <ColumnItem :value="data.kind.name" />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.EmploymentJobStatus)"
          :value="data.employmentJobStatus"
        />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.NoIncomeReason)"
          :value="data.noIncomeReason"
        />
      </template>
    </Column>
    <Column
      header="Details"
      style="min-width: 300px"
    >
      <template #body="{ data }">
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.JobTitle)"
          :value="data.jobTitle"
        />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.EmployerName)"
          :value="data.employerName"
        />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.OtherBenefitDescription)"
          :value="data.otherBenefitDescription"
        />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.IncomeAdditionalComments)"
          :value="data.incomeAdditionalComments"
        />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.RelationshipsAddress)"
          :value="data.relationshipsAddress"
        />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.AdditionalNotes)"
          :value="data.additionalNotes"
        />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.NatureOfBusiness)"
          :value="data.natureOfBusiness"
        />
        <ColumnItem
          v-if="showRowItem(data.kind.id, IncomeRows.BusinessName)"
          :value="data.businessName"
        />
      </template>
    </Column>
    <Column
      field="startDate"
      header="Start Date"
    >
      <template #body="{ data }">
        <ColumnItem :value="formatDate('dd/MM/yyyy', data.startDate)" />
      </template>
    </Column>
    <Column
      v-if="isPrevious"
      field="endDate"
      header="End Date"
    >
      <template #body="{ data }">
        <ColumnItem :value="formatDate('dd/MM/yyyy', data.endDate)" />
      </template>
    </Column>
    <Column
      field="estimatedTermInMonths"
      header="Time"
    >
      <template #body="{ data }">
        <ColumnItem :value="convertMonthsToYearsAndMonths(data.estimatedTermInMonths)" />
      </template>
    </Column>
    <Column
      v-if="!isPrevious"
      field="netMonthlyAmount"
      header="Net Mthly"
    >
      <template #body="{ data }">
        <ColumnItem :value="data.netMonthlyAmount.currency" />
      </template>
    </Column>
    <template #expansion="income">
      <div>
        <p class="text-2xl font-bold">{{ income.data.kind.name }}</p>

        <div class="my-4 grid grid-cols-4 gap-6">
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.IncomeSituation)"
            title="Income Situation"
            :value="income.data.incomeSituation"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.NoIncomeReason)"
            title="No Income Reason"
            :value="income.data.noIncomeReason"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.StartDate)"
            title="Start Date"
            :value="formatDate('dd/MM/yyyy', income.data.startDate)"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.EndDate) && isPrevious"
            title="End Date"
            :value="formatDate('dd/MM/yyyy', income.data.endDate)"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.Time)"
            title="Time"
            :value="convertMonthsToYearsAndMonths(income.data.estimatedTermInMonths)"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.EmploymentOnProbation)"
            title="Employment On Probation"
            :value="income.data.employmentOnProbation"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.EmploymentJobStatus)"
            title="Employment Job Status"
            :value="income.data.employmentJobStatus"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.JobTitle)"
            class="flex flex-col"
            title="Job Title"
            :value="income.data.jobTitle"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.BenefitAmount)"
            title="Income Amount"
            :value="income.data.benefitAmount.currency"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.BusinessName)"
            title="Business Name"
            :value="income.data.businessName"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.Abn)"
            title="ABN (manual)"
            :value="income.data.abn"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.NatureOfBusiness)"
            title="Nature of Business"
            :value="income.data.natureOfBusiness"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.SelfEmployedGstRegistered)"
            title="GST Registered"
            :value="income.data.selfEmployedGstRegistered"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.SelfEmployedDateRegisteredGst)"
            title="Date Registered GST"
            :value="formatDate('dd/MM/yyyy', income.data.selfEmployedDateRegisteredGst)"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.IncomeAddress)"
            title="Business Address"
            :value="income.data.address"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.NetIncome)"
            title="Income Amount"
            :value="income.data.netIncome.currency"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.IncomePeriod)"
            title="Income Period"
            :value="income.data.incomePeriod"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.OtherBenefitDescription)"
            title="Other Benefit Description"
            :value="income.data.otherBenefitDescription"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.AdditionalNotes)"
            title="Additional Comments"
            :value="income.data.additionalNotes"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.IncomeAddress)"
            title="Address"
            :value="income.data.address"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.EmploymentContactPerson) && !isPrevious"
            title="Employment Contact Person"
            :value="income.data.employmentContactPerson"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.EmploymentContactPhone) && !isPrevious"
            title="Employment Contact Phone"
            :value="income.data.employmentContactPhone"
          />
          <GridItem
            v-if="showDetailItem(income.data.kind.id, IncomeDetails.ContactPersonDirectMobile) && !isPrevious"
            title="Contact Person Direct Mobile"
            :value="income.data.contactPersonDirectMobile"
          />
        </div>

        <div
          v-if="income.data.kind.id === NodifiEnumKindsIncome.PAYGEmployment && !isPrevious"
          class="mt-10"
        >
          <p class="text-2xl font-bold">Base Salary/Wage Details</p>

          <div class="my-4 grid grid-cols-4 gap-6">
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.NetStandardPay)"
              title="Net Standard Pay"
              :value="income.data.netStandardPay.currency"
            />
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.IncomePeriod)"
              title="Income Period"
              :value="income.data.incomePeriod"
            />
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.GrossAnnualIncome)"
              title="Gross Annual Income"
              :value="income.data.grossAnnualIncome.currency"
            />
          </div>
        </div>

        <div
          v-if="income.data.kind.id === NodifiEnumKindsIncome.PAYGEmployment && !isPrevious"
          class="mt-10"
        >
          <p class="text-2xl font-bold">Additional Package Elements</p>
          <div class="my-4 grid grid-cols-4 gap-6">
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.OvertimePayMonthlyNet)"
              title="Overtime Pay (Monthly Net)"
              :value="income.data.overtimePayMonthlyNet.currency"
            />
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.BonusMonthlyNet)"
              title="Bonus (Monthly Net)"
              :value="income.data.bonusMonthlyNet.currency"
            />
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.CommissionMonthlyNet)"
              title="Commission (Monthly Net)"
              :value="income.data.commissionMonthlyNet.currency"
            />
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.WorkAllowanceNetMonthly)"
              title="Work Allowance (Monthly Net)"
              :value="income.data.workAllowanceNetMonthly.currency"
            />
          </div>
        </div>

        <div
          v-if="income.data.kind.id === NodifiEnumKindsIncome.SelfEmployed && !isPrevious"
          class="mt-10"
        >
          <p class="text-2xl font-bold">Income Details</p>

          <div class="my-4 grid grid-cols-4 gap-6">
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.GrossAnnualIncome)"
              title="Gross Annual Income"
              :value="income.data.grossAnnualIncome.currency"
            />
            <GridItem
              v-if="showDetailItem(income.data.kind.id, IncomeDetails.NetMonthlyAmount)"
              title="Net Monthly Amount"
              :value="income.data.netMonthlyAmount.currency"
            />
          </div>
        </div>
      </div>
    </template>
  </DataTable>
</template>
