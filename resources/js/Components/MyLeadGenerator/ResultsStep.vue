<script setup lang="ts">
import { useCarouselResponsive } from '@/Composables/MyLeadGenerator/useCarouselResponsive';
import { isLogo } from '@/Services/logo';
import { LoanTerms, StepNames } from '@/Types/MyLeadGenerator';
import useVuelidate from '@vuelidate/core';
import { between, helpers, required } from '@vuelidate/validators';
import type { MaybeComputedElementRef } from '@vueuse/core';
import currency from 'currency.js';
import Button from 'primevue/button';
import Carousel from 'primevue/carousel';
import Dropdown from 'primevue/dropdown';
import InputNumber from 'primevue/inputnumber';
import ProgressSpinner from 'primevue/progressspinner';
import { onActivated, ref, watch, watchEffect } from 'vue';
import { Logo } from '..';

const props = defineProps<{
  title: string;
  quotes: App.Data.Quotes.ResultData[];
  defaultAmount: number;
  defaultTerm: number;
  isLoading: boolean | undefined;
  widgetContainerRef: MaybeComputedElementRef;
}>();

const emits = defineEmits<{
  (e: 'onClickRecalculate', { loanAmount, term, balloon }: { loanAmount: number; term: number; balloon: number }): void;
}>();

const resultsLoanTermOptions = LoanTerms;
const resultsLoanAmount = ref(props.defaultAmount);
const resultsLoanTerm = ref(props.defaultTerm);
const resultsBalloon = ref(0);
const quote = ref<App.Data.Quotes.ResultData>();
const { renderComponent, visible } = useCarouselResponsive(props.widgetContainerRef, 3);

watchEffect(() => {
  resultsLoanAmount.value = props.defaultAmount;
  resultsLoanTerm.value = props.defaultTerm;
});

onActivated(() => {
  resultsLoanAmount.value = props.defaultAmount;
  resultsLoanTerm.value = props.defaultTerm;
});

// Workaround to re-render carousel and make it re-index when quote length changes
const carouselKey = ref(0);
watch(props.quotes, () => {
  carouselKey.value += 1;
});

const rules = {
  resultsLoanAmount: {
    required: helpers.withMessage('Please enter a loan amount.', required),
    between: helpers.withMessage('Please enter a loan amount between 5,000 and 10,000,000.', between(500, 10000000)),
  },
  resultsLoanTerm: { required: helpers.withMessage('Please select a loan term.', required) },
  resultsBalloon: { required: helpers.withMessage('Please enter a balloon amount.', required) },
  quote: { required: helpers.withMessage('Please select a quote.', required) },
};

const v = useVuelidate(
  rules,
  {
    resultsLoanAmount,
    resultsLoanTerm,
    resultsBalloon,
    quote,
  },
  { $registerAs: StepNames.results }
);

function onClickQuote(clickedQuote: App.Data.Quotes.ResultData) {
  quote.value = clickedQuote;
}

function onClickRecalculate() {
  return emits('onClickRecalculate', {
    loanAmount: resultsLoanAmount.value,
    term: resultsLoanTerm.value,
    balloon: resultsBalloon.value,
  });
}
</script>

<template>
  <div>
    <div class="nd-flex nd-flex-col nd-items-center">
      <h1 class="nd-mb-5 nd-text-3xl nd-font-bold nd-leading-10 nd-text-primary-500">
        {{ title }}
      </h1>
      <div class="nd-grid nd-w-full nd-grid-cols-1 @3xl:nd-grid-cols-3 nd-gap-3 nd-px-8 @3xl:nd-px-22">
        <div class="nd-w-full">
          <div class="nd-mb-3 nd-text-center nd-font-semibold">Amount</div>
          <InputNumber
            v-model="resultsLoanAmount"
            class="nd-w-full"
            placeholder="$"
            input-id="currency-aud"
            mode="currency"
            currency="AUD"
            locale="en-AU"
            :max="10000000"
            :min="5000"
            :max-fraction-digits="0"
            @blur="v.resultsLoanAmount.$touch"
          />
          <small class="p-error" id="input-error">{{ v.resultsLoanAmount.$errors[0]?.$message || '&nbsp;' }}</small>
        </div>
        <div class="nd-w-full">
          <div class="nd-mb-3 nd-text-center nd-font-semibold">Term</div>
          <Dropdown
            v-model="resultsLoanTerm"
            :options="resultsLoanTermOptions"
            option-label="label"
            option-value="value"
            class="nd-w-full"
            @blur="v.resultsLoanTerm.$touch"
          />
          <small class="p-error" id="input-error">{{ v.resultsLoanTerm.$errors[0]?.$message || '&nbsp;' }}</small>
        </div>
        <div class="nd-w-full">
          <div class="nd-mb-3 nd-text-center nd-font-semibold">Balloon</div>
          <InputNumber
            v-model="resultsBalloon"
            class="nd-w-full"
            placeholder="$"
            input-id="currency-aud"
            mode="currency"
            currency="AUD"
            locale="en-AU"
            :max="8000"
            :min="0"
            :max-fraction-digits="0"
            @blur="v.resultsBalloon.$touch"
          />
          <small class="p-error" id="input-error">{{ v.resultsBalloon.$errors[0]?.$message || '&nbsp;' }}</small>
        </div>
      </div>
      <div class="nd-mb-4 nd-px-8 @3xl:nd-px-24">
        <Button @click="onClickRecalculate()" label="Recalculate" :loading="isLoading"></Button>
      </div>
      <div class="nd-h-full nd-w-full" :class="[quotes.length === 1 && 'nd-px-12']">
        <div
          v-if="quotes.length === 0"
          class="nd-bg-primary-500 nd-rounded-md nd-text-white nd-p-6 nd-mx-6 nd-text-center"
        >
          Unfortunately your scenario does not match our quotable lender's criteria.
        </div>
        <Carousel
          v-if="quotes.length > 0 && renderComponent"
          :value="quotes"
          :key="carouselKey"
          :page="0"
          :num-visible="visible"
          :num-scroll="1"
          :show-navigators="quotes.length > 1"
        >
          <template #item="{ data }">
            <div
              class="nd-m-2 nd-rounded-md nd-bg-white nd-drop-shadow nd-p-4 nd-text-center nd-relative nd-min-w-60"
              @click="onClickQuote(data)"
              :class="[quote?.lenderSlug === data.lenderSlug && '!nd-outline !nd-outline-4 !nd-outline-primary-200']"
            >
              <div
                v-if="isLoading"
                class="nd-bg-gray-200/60 nd-h-full nd-w-full nd-absolute nd-z-50 nd-top-0 nd-left-0 nd-rounded-md nd-grid nd-place-content-center"
              >
                <ProgressSpinner class="!nd-h-24 !nd-w-24" stroke-width="'1'" />
              </div>
              <div class="nd-h-20 nd-grid nd-place-content-center">
                <div class="nd-flex nd-w-32 nd-align-center nd-justify-center nd-text-center">
                  <Logo v-if="isLogo(data.lenderSlug)" :logo="data.lenderSlug" />
                  <div v-else class="nd-uppercase nd-font-bold nd-text-xl nd-text-gray-800">
                    {{ data.name }}
                  </div>
                </div>
              </div>
              <div class="nd-m-2 nd-rounded-lg nd-bg-primary-100 nd-p-2 fixed">
                <div class="nd-font-bold">${{ data.monthlyPayment }} per month</div>
              </div>
              <div>
                <div class="nd-my-4">
                  <div class="nd-mb-1 nd-text-sm nd-font-thin nd-tracking-wide">Interest Rate</div>
                  <div class="nd-mb-1 nd-font-light">{{ data.customerRate }}%</div>
                </div>
                <div class="nd-my-4">
                  <div class="nd-mb-1 nd-text-sm nd-font-thin nd-tracking-wide">Comparison Rate</div>
                  <div class="nd-mb-1 nd-font-light">{{ data.comparisonRate }}%</div>
                </div>
                <div class="nd-my-4">
                  <div class="nd-mb-1 nd-text-sm nd-font-thin nd-tracking-wide">Loan Amount</div>
                  <div class="nd-mb-1 nd-font-light">{{ currency(data.loanAmount).format() }}</div>
                </div>
                <div class="nd-my-4">
                  <div class="nd-mb-1 nd-text-sm nd-font-thin nd-tracking-wide">Bank Setup Fees</div>
                  <div class="nd-mb-1 nd-font-light">{{ currency(data.bankSetupFee).format() }}</div>
                </div>
                <div class="nd-my-4">
                  <div class="nd-mb-1 nd-text-sm nd-font-thin nd-tracking-wide">Amount Financed</div>
                  <div class="nd-mb-1 nd-font-light">{{ currency(data.amountFinanced).format() }}</div>
                </div>
                <div>
                  <Button severity="warning" class="!nd-justify-center">
                    <div class="!nd-font-bold nd-min-w-24">Select</div>
                  </Button>
                </div>
              </div>
            </div>
          </template>
        </Carousel>
      </div>
      <div class="nd-mt-2 nd-mb-2" v-if="quotes.length > 0">
        <small class="p-error" id="input-error">{{ v.quote.$errors[0]?.$message || '&nbsp;' }}</small>
      </div>
      <div class="nd-max-w-2xl nd-mt-3 nd-text-center nd-flex nd-flex-col nd-space-y-2">
        <small class="nd-block">
          The information provided on this site is on the understanding that it is for illustrative and discussion
          purposes only. Whilst all care and attention is taken in its preparation, before you accept a loan offer you
          should check it carefully to ensure that the terms of the loan meet your requirements. The comparison rate is
          based on a loan of $30,000 over a term of 5 years.
        </small>
        <small>
          <b>WARNING :</b> This comparison rate is true only for the examples given and may not include all fees and
          charges. Different terms, fees or other loan amounts might result in a different comparison rate.
        </small>
        <small>LMG Asset Finance, Credit Representative of Nodifi Pty Ltd | Australian Credit Licence 518444</small>
      </div>
    </div>
  </div>
</template>
