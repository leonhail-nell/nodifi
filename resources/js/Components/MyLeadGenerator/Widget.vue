<script setup lang="ts">
import { useWidgetTheme } from '@/Composables/MyLeadGenerator/useWidgetTheme';
import { getFallbackLogo } from '@/Services/tenant';
import { useWidgetFetch } from '@/Services/widget';
import {
  ResidentialSituation,
  Status,
  StepNames,
  assetTypeToAssetTypeEnum,
  type StepNamesType,
  type StepperType,
} from '@/Types/MyLeadGenerator';
import { CheckIcon } from '@heroicons/vue/24/outline';
import useVuelidate from '@vuelidate/core';
import { useStepper } from '@vueuse/core';
import { sortBy } from 'lodash';
import Button from 'primevue/button';
import ProgressSpinner from 'primevue/progressspinner';
import { computed, ref, watch } from 'vue';
import EmploymentStep from './EmploymentStep.vue';
import LoanPurposeStep from './LoanPurposeStep.vue';
import ResidentialStep from './ResidentialStep.vue';
import ResultsStep from './ResultsStep.vue';
import YourDetailsStep from './YourDetailsStep.vue';
import YourHistoryStep from './YourHistoryStep.vue';

const { isMounting, initializeData } = useWidgetTheme();

async function validateStep(stepName: StepNamesType) {
  // Step will always be an instance of Step as calls to get() are typed
  // eslint-disable-next-line @typescript-eslint/no-non-null-assertion
  const step = stepper.get(stepName)!;

  if (await v.value.$getResultsForChild(stepName)?.$validate()) {
    step.status = Status.completed;
    return true;
  }

  step.status = Status.upcoming;
  return false;
}

const stepper = useStepper<StepperType>({
  loanPurpose: {
    title: 'Loan Purpose',
    isValid: () => validateStep(StepNames.loanPurpose),
    component: () => LoanPurposeStep,
    status: Status.upcoming,
    next: onClickNext,
  },
  residential: {
    title: 'Residential',
    isValid: () => validateStep(StepNames.residential),
    component: () => ResidentialStep,
    status: Status.upcoming,
    next: onClickNext,
  },
  employment: {
    title: 'Employment',
    isValid: () => validateStep(StepNames.employment),
    component: () => EmploymentStep,
    status: Status.upcoming,
    next: onClickNext,
  },
  yourHistory: {
    title: 'Your History',
    isValid: () => validateStep(StepNames.yourHistory),
    component: () => YourHistoryStep,
    status: Status.upcoming,
    next: onFetchResults,
  },
  results: {
    title: 'Results',
    isValid: () => validateStep(StepNames.results),
    component: () => ResultsStep,
    status: Status.upcoming,
    next: onClickNext,
  },
  yourDetails: {
    title: 'Your Details',
    isValid: () => validateStep(StepNames.yourDetails),
    component: () => YourDetailsStep,
    status: Status.upcoming,
    next: onSubmit,
  },
});

function resetForm() {
  resetValidatorsAndData();
  resetStepperStatuses();
  isLoading.value = false;
  isComplete.value = false;
  stepper.goBackTo('loanPurpose');
}

function resetValidatorsAndData() {
  v.value.loanPurpose.assetType.$model = null;
  v.value.loanPurpose.assetSubType.$model = null;
  v.value.loanPurpose.assetYear.$model = undefined;
  v.value.loanPurpose.loanAmount.$model = undefined;
  v.value.loanPurpose.loanTerm.$model = 5;
  v.value.loanPurpose.assetCondition.$model = undefined;
  v.value.loanPurpose.vendorType.$model = undefined;
  v.value.residential.moveInDate.$model = undefined;
  v.value.residential.residentialSituation.$model = null;
  v.value.employment.employmentJobStatus.$model = null;
  v.value.employment.employmentStartDate.$model = undefined;
  v.value.yourHistory.dateOfBirth.$model = undefined;
  v.value.yourHistory.creditHistory.$model = null;
  v.value.yourHistory.previouslyBankrupt.$model = null;
  v.value.results.resultsLoanAmount.$model = undefined;
  v.value.results.resultsLoanTerm.$model = 3;
  v.value.results.resultsBalloon.$model = 0;
  v.value.results.quote.$model = undefined;
  v.value.yourDetails.firstName.$model = undefined;
  v.value.yourDetails.lastName.$model = undefined;
  v.value.yourDetails.mobile.$model = undefined;
  v.value.yourDetails.email.$model = undefined;
  v.value.loanPurpose.$reset();
  v.value.residential.$reset();
  v.value.employment.$reset();
  v.value.yourHistory.$reset();
  v.value.results.$reset();
  v.value.yourDetails.$reset();
}

function resetStepperStatuses() {
  v.value.loanPurpose.$reset();
  v.value.residential.$reset();
  v.value.employment.$reset();
  v.value.yourHistory.$reset();
  v.value.results.$reset();
  v.value.yourDetails.$reset();
  stepper.steps.value.loanPurpose.status = Status.upcoming;
  stepper.steps.value.residential.status = Status.upcoming;
  stepper.steps.value.employment.status = Status.upcoming;
  stepper.steps.value.yourHistory.status = Status.upcoming;
  stepper.steps.value.results.status = Status.upcoming;
  stepper.steps.value.yourDetails.status = Status.upcoming;
}

async function onSubmit() {
  if (!(await validateStep(StepNames.yourDetails))) {
    return;
  }

  isLoading.value = true;
  const { statusCode } = await useWidgetFetch('submit')
    .post({
      quote_id: quoteData.value?.id,
      selected_lender_name: v.value.results.quote.$model.name,
      first_name: v.value.yourDetails.firstName.$model,
      last_name: v.value.yourDetails.lastName.$model,
      mobile_number: v.value.yourDetails.mobile.$model,
      email: v.value.yourDetails.email.$model,
    })
    .json();

  if (statusCode.value === 200) {
    isComplete.value = true;
    isLoading.value = false;
  }
}

async function onClickNext() {
  if (await stepper.current.value.isValid()) {
    stepper.goToNext();
  }
}

async function onClickNavItem(stepId: keyof StepperType) {
  if (!stepper.isNext(stepId)) {
    return;
  }

  if (await stepper.current.value.isValid()) {
    stepper.goToNext();
  }
}

const quoteData = ref<App.Data.Quotes.QuoteSettingData>();
const isLoading = ref(false);
const isComplete = ref(false);
const isPropertyOwner = computed(() => {
  return (
    v.value.residential.residentialSituation.$model === ResidentialSituation.MortgageOwnerOccupied ||
    v.value.residential.residentialSituation.$model === ResidentialSituation.OwnOutright
  );
});

async function fetchQuotes(loanAmount?: number, term?: number, balloon?: number) {
  isLoading.value = true;

  const { data } = await useWidgetFetch('run-quote')
    .post({
      asset_year: Number(v.value.loanPurpose.assetYear.$model),
      amount_required: loanAmount ? loanAmount : v.value.loanPurpose.loanAmount.$model,
      term_requested: term ? term : v.value.loanPurpose.loanTerm.$model,
      asset_type: assetTypeToAssetTypeEnum(
        v.value.loanPurpose.assetSubType.$model?.label ?? v.value.loanPurpose.assetType.$model?.label
      ),
      asset_condition: v.value.loanPurpose.assetCondition.$model,
      sale_type: v.value.loanPurpose.vendorType.$model,
      residential_move_in_date: v.value.residential.moveInDate.$model,
      residential_status: v.value.residential.residentialSituation.$model,
      property_owner: isPropertyOwner.value,
      employment_status: v.value.employment.employmentJobStatus.$model,
      employment_start_date: v.value.employment.employmentStartDate.$model,
      date_of_birth: v.value.yourHistory.dateOfBirth.$model,
      credit_status: v.value.yourHistory.creditHistory.$model,
      previously_bankrupt: v.value.yourHistory.previouslyBankrupt.$model,
      balloon_requested: balloon ? balloon : 0,
    })
    .json();

  if (data) {
    quoteData.value = data.value;
    isLoading.value = false;
    return true;
  }
  return false;
}

async function onFetchResults() {
  if (!(await stepper.current.value.isValid())) {
    return;
  }

  const result = await fetchQuotes();

  if (result) {
    stepper.goToNext();
  }
}

async function refetchQuotes(loanAmount: number, term: number, balloon: number) {
  await fetchQuotes(loanAmount, term, balloon);
}

const v = useVuelidate();

const container = ref<HTMLElement | null>();

watch(stepper.index, () => {
  container.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
});
</script>

<template>
  <div class="nd-widget nd-max-w-4xl nd-@container nd-h-auto xl:nd-h-full nd-mx-auto" ref="container">
    <div
      v-if="isMounting"
      class="nd-max-w-4xl nd-min-h-full nd-rounded nd-bg-gray-50 nd-px-8 nd-py-6 @3xl:nd-px-28 @3xl:nd-py-12 nd-shadow-md nd-grid nd-place-content-center"
    >
      <ProgressSpinner />
    </div>
    <div
      v-else
      class="nd-mx-auto nd-min-h-full nd-max-w-4xl nd-rounded nd-bg-gray-50 nd-shadow-md nd-flex nd-flex-col"
      :class="[stepper.isCurrent(StepNames.results) ? '' : 'nd-px-8 nd-py-6 @3xl:nd-px-28 @3xl:nd-py-12']"
    >
      <div>
        <!-- STEPPER NAV -->
        <nav
          aria-label="Progress"
          class="nd-mt-4 nd-mb-6 @3xl:nd-mb-14 @3xl:nd-mt-0"
          :class="[stepper.isCurrent(StepNames.results) ? 'nd-px-8 nd-pt-6 @3xl:nd-px-28 @3xl:nd-pt-12' : '']"
        >
          <ol role="list" class="nd-flex nd-items-center nd-justify-center">
            <li
              v-for="(step, id, i) in stepper.steps.value"
              :key="i"
              class="nd-relative"
              :class="[i !== stepper.stepNames.value.length - 1 ? 'nd-pr-8 @3xl:nd-pr-20' : '']"
            >
              <template v-if="step.status === 'completed'">
                <div class="nd-absolute nd-inset-0 nd-flex nd-items-center" aria-hidden="true">
                  <div class="nd-h-0.5 nd-w-full nd-bg-primary-500" />
                </div>
                <div
                  @click="onClickNavItem(id)"
                  class="nd-relative nd-flex nd-h-6 nd-w-6 nd-items-center nd-justify-center nd-rounded-full nd-bg-primary-500"
                >
                  <CheckIcon class="nd-h-5 nd-w-5 nd-text-white" aria-hidden="true" />
                  <div
                    class="nd-absolute nd-top-8 nd-hidden nd-text-center nd-text-sm nd-font-extralight nd-tracking-wide @3xl:nd-block @3xl:nd-w-32"
                  >
                    {{ step.title }}
                  </div>
                </div>
              </template>
              <template v-else-if="stepper.current.value === step">
                <div class="nd-absolute nd-inset-0 nd-flex nd-items-center" aria-hidden="true">
                  <div class="nd-h-0.5 nd-w-full nd-bg-gray-200" />
                </div>
                <div
                  class="nd-relative nd-flex nd-h-6 nd-w-6 nd-items-center nd-justify-center nd-rounded-full nd-border-2 nd-border-primary-500 nd-bg-white"
                  aria-current="step"
                >
                  <span class="nd-h-2.5 nd-w-2.5 nd-rounded-full nd-bg-primary-500" aria-hidden="true" />
                  <div
                    class="nd-absolute nd-top-8 nd-hidden nd-text-center nd-text-sm nd-font-extralight nd-tracking-wide @3xl:nd-block @3xl:nd-w-32"
                  >
                    {{ step.title }}
                  </div>
                </div>
              </template>
              <template v-else>
                <div class="nd-absolute nd-inset-0 nd-flex nd-items-center" aria-hidden="true">
                  <div class="nd-h-0.5 nd-w-full nd-bg-gray-200" />
                </div>
                <div
                  @click="onClickNavItem(id)"
                  class="nd-relative nd-flex nd-h-6 nd-w-6 nd-items-center nd-justify-center nd-rounded-full nd-border-2 nd-border-gray-300 nd-bg-white group"
                  :class="[stepper.isNext(id) && 'nd-cursor-pointer']"
                >
                  <span class="nd-h-2.5 nd-w-2.5 nd-rounded-full nd-bg-transparent" aria-hidden="true" />
                  <div
                    class="nd-absolute nd-top-8 nd-hidden nd-text-center nd-text-sm nd-font-extralight nd-tracking-wide @3xl:nd-block @3xl:nd-w-32"
                  >
                    {{ step.title }}
                  </div>
                </div>
              </template>
            </li>
          </ol>
        </nav>

        <div>
          <div class="nd-mt-2 nd-flex nd-flex-col nd-justify-center nd-text-black">
            <div>
              <KeepAlive>
                <LoanPurposeStep v-if="stepper.isCurrent(StepNames.loanPurpose)" :title="stepper.current.value.title" />
              </KeepAlive>

              <KeepAlive>
                <ResidentialStep v-if="stepper.isCurrent(StepNames.residential)" :title="stepper.current.value.title" />
              </KeepAlive>

              <KeepAlive>
                <EmploymentStep v-if="stepper.isCurrent(StepNames.employment)" :title="stepper.current.value.title" />
              </KeepAlive>

              <KeepAlive>
                <YourHistoryStep v-if="stepper.isCurrent(StepNames.yourHistory)" :title="stepper.current.value.title" />
              </KeepAlive>

              <KeepAlive>
                <ResultsStep
                  v-if="stepper.isCurrent(StepNames.results)"
                  :title="stepper.current.value.title"
                  :quotes="sortBy(quoteData?.results as App.Data.Quotes.ResultData[], (r) => r.monthlyPayment)"
                  :default-amount="v.loanPurpose.loanAmount.$model"
                  :default-term="v.loanPurpose.loanTerm.$model"
                  @on-click-recalculate="({ loanAmount, term, balloon }) => refetchQuotes(loanAmount, term, balloon)"
                  :is-loading="isLoading"
                  :widget-container-ref="container"
                />
              </KeepAlive>

              <KeepAlive>
                <YourDetailsStep
                  v-if="stepper.isCurrent(StepNames.yourDetails)"
                  :title="stepper.current.value.title"
                  :is-complete="isComplete"
                  :loan-purpose="v.loanPurpose?.assetType?.$model?.label"
                  :logo-url="initializeData?.user?.defaultGroup?.logoUrl ?? ''"
                  :logo-fallback="getFallbackLogo(initializeData.tenant)"
                  :target="initializeData.group?.widget?.target"
                  @on-click-start-new-quote="resetForm"
                />
              </KeepAlive>
            </div>
          </div>
        </div>
      </div>
      <div
        v-if="!isComplete"
        class="nd-flex nd-flex-row nd-justify-between nd-w-full nd-mt-auto"
        :class="[stepper.isCurrent(StepNames.results) ? 'nd-px-8 nd-pb-6 @3xl:nd-px-28 @3xl:nd-pb-12' : '']"
      >
        <Button
          v-show="!stepper.isFirst.value"
          class="xs:nd-w-48 nd-w-44"
          severity="secondary"
          label="Back"
          @click="stepper.goToPrevious"
          :disabled="isLoading"
        />
        <div class="xs:nd-w-48 nd-w-44" :class="[stepper.isFirst.value && '!nd-ml-auto']">
          <Button
            class="nd-w-full"
            :label="stepper.isLast.value ? 'Submit' : 'Next'"
            :disabled="isLoading"
            @click="stepper.current.value.next"
          />
        </div>
      </div>
    </div>
  </div>
</template>
