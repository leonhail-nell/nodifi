<script setup lang="ts">
import {
  ApplicationInformationForm,
  ExpensesForm,
  IncomeForm,
  LenderResults,
  MonthlyCommitmentForm,
  Title,
} from '@/Components';
import { NodifiServiceabilityEnumResidentialStatus, type ServicingCalculatorForm } from '@/Types';
import { router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { route } from 'momentum-trail';
import { ref, watch } from 'vue';

defineProps<{
  lenders: App.Data.ServicingCalculator.LenderData[];
}>();

const form = ref<ServicingCalculatorForm>({
  applicants: 1,
  relationshipStatus: 'Single',
  dependantCount: 0,
  residentialStatus: 'Employer Provided',
  state: 'SA',
  netMonthlyTotalIncomeNonBorrowingSpouse: null,
  ownerOccupiedMortgageBalance: null,
  accommodationExpense: null,
  creditCardLimit: null,
  otherLiabilityExpenses: null,
  generalLivingDeclared: null,
  netMonthlyTotalIncomePrimaryApplicant: null,
  netMonthlyTotalIncomeSecondaryApplicant: null,
  newCommitmentMonthlyPayment: null,
});

const parsedForm = () => {
  return {
    applicants: form.value.applicants,
    relationship_status: form.value.relationshipStatus,
    dependant_count: form.value.dependantCount,
    residential_status: form.value.residentialStatus,
    state: form.value.state,
    accommodation_expense: form.value.accommodationExpense,
    credit_card_limit: form.value.creditCardLimit,
    other_liability_expenses: form.value.otherLiabilityExpenses,
    general_living_declared: form.value.generalLivingDeclared,
    net_monthly_total_income_primary_applicant: form.value.netMonthlyTotalIncomePrimaryApplicant,
    net_monthly_total_income_secondary_applicant: form.value.netMonthlyTotalIncomeSecondaryApplicant,
    new_commitment_monthly_payment: form.value.newCommitmentMonthlyPayment,
  };
};

const getLenderResult = () =>
  debounce(() => {
    if (
      form.value.netMonthlyTotalIncomePrimaryApplicant &&
      form.value.generalLivingDeclared &&
      form.value.newCommitmentMonthlyPayment
    ) {
      router.post(route('inertia.servicing-calculator.calculate'), parsedForm(), {
        preserveState: true,
      });
    }
  }, 2000);

watch(form.value, getLenderResult());
</script>

<template>
  <div class="relative">
    <div class="mt-6 flex w-full gap-6">
      <div class="relative">
        <Title page="Tools" sub-page="Consumer Servicing Calculator" />
        <div class="flex !h-[calc(100vh-220px)] flex-col gap-6 overflow-auto">
          <div class="flex w-full flex-col gap-6 px-2 lg:flex-row">
            <ApplicationInformationForm
              v-model:applicants="form.applicants"
              v-model:relationshipStatus="form.relationshipStatus"
              v-model:dependantCount="form.dependantCount"
              v-model:residential-status="form.residentialStatus"
              v-model:state="form.state"
              class="flex-1"
            />
            <ExpensesForm
              class="flex-1"
              v-model:accommodationExpense="form.accommodationExpense"
              v-model:creditCardLimit="form.creditCardLimit"
              v-model:otherLiabilityExpenses="form.otherLiabilityExpenses"
              v-model:generalLivingDeclared="form.generalLivingDeclared"
              v-model:ownerOccupiedMortgageBalance="form.ownerOccupiedMortgageBalance"
              :is-mortgage="NodifiServiceabilityEnumResidentialStatus.MortgageOwnerOccupied === form.residentialStatus"
            />
          </div>
          <div class="flex w-full gap-6 px-2">
            <IncomeForm
              class="flex-1"
              :has-second-applicant="form.applicants === 2"
              v-model:netMonthlyTotalIncomePrimaryApplicant="form.netMonthlyTotalIncomePrimaryApplicant"
              v-model:netMonthlyTotalIncomeSecondaryApplicant="form.netMonthlyTotalIncomeSecondaryApplicant"
            />
            <MonthlyCommitmentForm
              v-model:newCommitmentMonthlyPayment="form.newCommitmentMonthlyPayment"
              class="flex-1"
            />
          </div>

          <div class="relative px-2">
            <div class="text-sm font-semibold leading-normal tracking-tight text-gray-900">Disclaimer</div>
            <p class="text-sm leading-normal tracking-tight text-gray-600">
              The information provided on this website is provided for general education purposes, it should not be
              relied upon for the purpose of entering into any legal or financial commitments. While we have made every
              attempt to ensure that the information contained in this Site has been obtained from reliable sources,
              Nodifi is not responsible for any errors or omissions, or for the results obtained from the use of this
              information. All information in this Site is provided “as is”, with no guarantee of completeness,
              accuracy, timeliness or of the results obtained from the use of this information, and without warranty of
              any kind, express or implied, including, but not limited to warranties of performance, merchantability and
              fitness for a particular purpose. In no event will Nodifi, its related entities, agents or employees
              thereof be liable to you or anyone else for any decision made or action taken in reliance on the
              information in this Site or for any consequential, special or similar damages.
            </p>
          </div>
        </div>
      </div>

      <div ref="results" class="mt-12 !min-w-[390px] !flex-shrink-0 transition-all">
        <LenderResults :lenders="lenders" />
      </div>
    </div>
  </div>
</template>
