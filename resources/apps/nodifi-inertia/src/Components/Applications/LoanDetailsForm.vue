<script setup lang="ts">
  import { useHttp } from '@/Composables';
  import { ApplicationInertia } from '@/Constants';
  import { formatDate } from '@/Services/string';
  import { useForm } from '@inertiajs/vue3';
  import {
    NodifiEnumValuesAppLoanType,
    NodifiEnumValuesFrequency,
    NodifiEnumValuesPaymentTerm,
    NodifiEnumValuesSaleType,
  } from '@nodifi/types';
  import useVuelidate from '@vuelidate/core';
  import { helpers, required } from '@vuelidate/validators';
  import VueDatePicker from '@vuepic/vue-datepicker';
  import { route } from 'momentum-trail';
  import Button from 'primevue/button';
  import Checkbox from 'primevue/checkbox';
  import Dialog from 'primevue/dialog';
  import Divider from 'primevue/divider';
  import Dropdown from 'primevue/dropdown';
  import Editor from 'primevue/editor';
  import InputNumber from 'primevue/inputnumber';
  import InputText from 'primevue/inputtext';
  import { computed, onMounted, reactive, ref } from 'vue';

  const props = defineProps<{
    loan: App.Data.Applications.LoanData;
    application: App.Data.Applications.ApplicationData;
    visible: boolean;
  }>();

  const emits = defineEmits<{
    (e: 'close'): void;
  }>();

  const { getLenders } = useHttp();

  const lendersOptions = ref();

  const isPersonalOrBusiness = computed(() =>
    [NodifiEnumValuesAppLoanType.PersonalLoan, NodifiEnumValuesAppLoanType.BusinessFunding].includes(
      props.application.type as 'Business Funding' | 'Personal Loan'
    )
  );

  const totalFinancedFees = computed(() => {
    return new Intl.NumberFormat('en-AU', { style: 'currency', currency: 'AUD' }).format(
      (form.origination_fee_financed ? form.actual_broker_fee : 0) +
        (form.bank_fees_financed ? form.actual_bank_fees : 0) +
        (form.risk_fee_financed ? form.actual_risk_fee : 0) +
        (form.ppsr_fee_financed ? form.actual_ppsr_fee : 0) +
        (form.other_bank_fees_financed ? form.actual_other_bank_fees : 0)
    );
  });

  const totalUpfrontFees = computed(() => {
    return new Intl.NumberFormat('en-AU', { style: 'currency', currency: 'AUD' }).format(
      (!form.origination_fee_financed ? form.actual_broker_fee : 0) +
        (!form.bank_fees_financed ? form.actual_bank_fees : 0) +
        (!form.risk_fee_financed ? form.actual_risk_fee : 0) +
        (!form.ppsr_fee_financed ? form.actual_ppsr_fee : 0) +
        (!form.other_bank_fees_financed ? form.actual_other_bank_fees : 0)
    );
  });

  const form = reactive({
    actual_lender_id: props.loan.lender?.id,
    actual_lender_reference: props.loan.lenderReference,
    actual_term_months: props.loan.actualTermMonths,
    actual_balloon: Number(props.loan.actualBalloon.value),
    actual_customer_rate: Number(props.loan.actualCustomerRate),
    actual_base_rate: Number(props.loan.actualBaseRate),
    actual_payment_frequency: props.loan.actualPaymentFrequency,
    actual_payment_terms: props.loan.actualPaymentTerms,
    actual_broker_commission_inc_gst: Number(props.loan.actualBrokerCommission.value),
    actual_monthly_payments: Number(props.loan.actualMonthlyPayments.value),
    actual_account_fee: Number(props.loan.actualAccountFee.value),
    actual_broker_fee: Number(props.loan.originationFee.value),
    actual_bank_fees: Number(props.loan.establishmentFee.value),
    actual_risk_fee: Number(props.loan.riskFee.value),
    actual_ppsr_fee: Number(props.loan.ppsrFee.value),
    sale_type: props.loan.saleType,
    actual_required_loan_amount: Number(props.loan.requiredLoanAmount.value),
    personal_loan_reason: props.loan.personalLoanReason,
    payout_quote: Number(props.loan.payoutQuote.value),
    payout_expiry: props.loan.payoutExpiry ?? '',
    actual_payout_amount: Number(props.loan.actualPayoutAmount.value),
    actual_other_bank_fees: Number(props.loan.actualOtherBankFees.value),
    origination_fee_financed: props.loan.originationFeeFinanced,
    risk_fee_financed: props.loan.riskFeeFinanced,
    ppsr_fee_financed: props.loan.ppsrFeeFinanced,
    other_bank_fees_financed: props.loan.otherBankFeesFinanced,
    bank_fees_financed: props.loan.bankFeesFinanced,
    notes: props.application.notes,
    actual_early_payout_date: props.application.actualEarlyPayoutDate,
    actual_lender_rebate: Number(props.loan.actualLenderRebate.value),
  });

  const v = useVuelidate(
    {
      actual_lender_id: {
        required: helpers.withMessage('Please select a Lender.', required),
      },
      actual_lender_reference: {
        required: helpers.withMessage('Please enter a Loan Reference.', required),
      },
      actual_term_months: {
        required: helpers.withMessage('Please select a Loan Term.', required),
      },
      actual_customer_rate: {
        required: helpers.withMessage('Please enter a Loan Rate.', required),
      },
      actual_base_rate: {
        required: helpers.withMessage('Please enter a Base Rate.', required),
      },
      actual_payment_frequency: {
        required: helpers.withMessage('Please select a Payment Frequency.', required),
      },
      actual_payment_terms: {
        required: helpers.withMessage('Please select a Payment Terms.', required),
      },
      actual_broker_commission_inc_gst: {
        required: helpers.withMessage('Please enter a Brokerage Inc Gst.', required),
      },
      actual_monthly_payments: {
        required: helpers.withMessage('Please enter a Regular Monthly Payment (AKF).', required),
      },
      actual_account_fee: {
        required: helpers.withMessage('Please enter a Monthly Account Keeping Fees (AKF).', required),
      },
      actual_broker_fee: {
        required: helpers.withMessage('Please enter a Origination Fee.', required),
      },
      actual_bank_fees: {
        required: helpers.withMessage('Please enter a Establishment Fee.', required),
      },
      actual_risk_fee: {
        required: helpers.withMessage('Please enter a Risk Fee.', required),
      },
    },
    form
  );

  const paymentFrequencyOptions = ref([
    { id: NodifiEnumValuesFrequency.Weekly, value: 'Weekly' },
    { id: NodifiEnumValuesFrequency.Fortnightly, value: 'Fortnightly' },
    { id: NodifiEnumValuesFrequency.Monthly, value: 'Monthly' },
  ]);

  const loanTermOptions = ref([
    { id: 12, value: '12 months' },
    { id: 24, value: '24 months' },
    { id: 36, value: '36 months' },
    { id: 48, value: '48 months' },
    { id: 60, value: '60 months' },
    { id: 72, value: '72 months' },
    { id: 84, value: '84 months' },
  ]);

  const paymentTermsOptions = ref([
    { id: NodifiEnumValuesPaymentTerm.InArrears, value: 'In Arrears' },
    { id: NodifiEnumValuesPaymentTerm.InAdvance, value: 'In Advance' },
  ]);

  const saleTypeOptions = ref([
    { id: NodifiEnumValuesSaleType.Dealer, value: 'Dealer' },
    { id: NodifiEnumValuesSaleType.PrivateSale, value: 'Private Sale' },
    { id: NodifiEnumValuesSaleType.Refinance, value: 'Refinance' },
    { id: NodifiEnumValuesSaleType.SaleBuyback, value: 'Sale Buyback' },
  ]);

  const editorField = ref();

  async function handleSubmit() {
    if (await v.value.$validate()) {
      useForm(form).submit(
        'post',
        route(ApplicationInertia.EditLoanDetails, {
          application: props.application.guid,
        }),
        {
          preserveScroll: true,
          onSuccess: () => {
            emits('close');
          },
        }
      );
    }
  }

  async function editorLoad() {
    const delta = editorField.value.quill.clipboard.convert({ html: form.notes });
    editorField.value.quill.setContents(delta, 'silent');
  }

  onMounted(async () => {
    const response = await getLenders();
    lendersOptions.value = response.map((lender) => ({ id: lender.id, value: lender.name }));
  });
</script>
<template>
  <Dialog
    :visible="visible"
    @update:visible="emits('close')"
    modal
    class="w-9/12 bg-white !p-0"
    :pt="{ footer: { class: '!p-0' } }"
  >
    <template #header>
      <p class="mr-10 text-3xl font-bold">Edit Loan Specific Details</p>
    </template>

    <div class="mt-4 grid grid-cols-3 gap-5 md:grid-cols-4">
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Lender</p>
        <Dropdown
          v-model="form.actual_lender_id"
          class="w-full"
          :options="lendersOptions"
          option-label="value"
          option-value="id"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_lender_id.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Loan Reference</p>
        <InputText
          v-model="form.actual_lender_reference"
          type="text"
          @blur="v.actual_lender_reference.$touch()"
          class="w-full"
          :class="[v.actual_lender_reference.$errors.length && 'p-invalid']"
          placeholder="Lender Reference"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_lender_reference.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Loan Term</p>
        <Dropdown
          v-model="form.actual_term_months"
          class="w-full"
          :options="loanTermOptions"
          option-label="value"
          option-value="id"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_term_months.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div
        v-if="!isPersonalOrBusiness"
        class="flex flex-col"
      >
        <p class="text-sm font-bold leading-6">Balloon</p>
        <InputNumber
          v-model="form.actual_balloon"
          @blur="v.actual_balloon.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          placeholder="Balloon"
          :max="1000000"
          :min="0"
        />
      </div>
      <div v-else></div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Loan Rate</p>
        <InputNumber
          v-model="form.actual_customer_rate"
          @blur="v.actual_customer_rate.$touch()"
          class="w-full"
          :class="{
            'p-invalid': v.actual_base_rate.$errors?.length,
          }"
          mode="decimal"
          suffix="%"
          :min-fraction-digits="2"
          :max-fraction-digits="2"
          :max="100"
          :min="0"
          :step="0.25"
          placeholder="Loan Rate"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_customer_rate.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Base Rate</p>
        <InputNumber
          v-model="form.actual_base_rate"
          class="nd-w-full"
          :class="{
            'p-invalid': v.actual_base_rate.$errors?.length,
          }"
          mode="decimal"
          :min-fraction-digits="2"
          :max-fraction-digits="2"
          :max="100"
          :min="0"
          :step="0.25"
          suffix="%"
          placeholder="Base Rate"
          @blur="v.actual_base_rate.$touch"
        >
        </InputNumber>
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_base_rate.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Brokerage Inc Gst</p>
        <InputNumber
          v-model="form.actual_broker_commission_inc_gst"
          type="text"
          @blur="v.actual_broker_commission_inc_gst.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_broker_commission_inc_gst.$errors.length && 'p-invalid']"
          placeholder="Brokerage Inc Gst"
          :max="100000"
          :min="0"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_broker_fee.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div></div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Payment Frequency</p>
        <Dropdown
          v-model="form.actual_payment_frequency"
          class="w-full"
          :options="paymentFrequencyOptions"
          option-label="value"
          option-value="id"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_payment_frequency.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Payment Terms</p>
        <Dropdown
          v-model="form.actual_payment_terms"
          class="w-full"
          :options="paymentTermsOptions"
          option-label="value"
          option-value="id"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_payment_terms.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Regular Monthly Payment (AKF)</p>
        <InputNumber
          v-model="form.actual_monthly_payments"
          type="text"
          @blur="v.actual_monthly_payments.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_monthly_payments.$errors.length && 'p-invalid']"
          placeholder="Regular Monthly Payment (AKF)"
          :max="100000"
          :min="0"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_monthly_payments.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Monthly Account Keeping Fees (AKF)</p>
        <InputNumber
          v-model="form.actual_account_fee"
          type="text"
          @blur="v.actual_account_fee.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_account_fee.$errors.length && 'p-invalid']"
          placeholder="Monthly Account Keeping Fees (AKF)"
          :max="100000"
          :min="0"
        />
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.actual_account_fee.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>

    <p class="text-xl font-bold">Requirements</p>
    <div class="mb-4 mt-4 grid grid-cols-3 gap-5 md:grid-cols-4">
      <div
        v-if="!isPersonalOrBusiness"
        class="flex flex-col"
      >
        <p class="text-sm font-bold leading-6">Sale Type</p>
        <Dropdown
          v-model="form.sale_type"
          class="w-full"
          :options="saleTypeOptions"
          option-label="value"
          option-value="id"
        />
      </div>
      <div
        v-else
        class="flex flex-col"
      >
        <p class="text-sm font-bold leading-6">Required Loan Amount</p>
        <InputNumber
          v-model="form.actual_required_loan_amount"
          type="text"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          placeholder="Required Loan Amount"
          :max="100000000"
          :min="0"
        />
      </div>
      <div
        v-if="isPersonalOrBusiness"
        class="flex flex-col"
      >
        <p class="text-sm font-bold leading-6">Loan Reason</p>
        <InputText
          v-model="form.personal_loan_reason"
          type="text"
          class="w-full"
          placeholder="Loan Reason"
        />
      </div>
      <div v-else></div>
      <div></div>
      <div></div>
    </div>

    <p class="text-xl font-bold">Fees</p>
    <div class="mb-4 mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
      <div class="flex flex-row items-center justify-between">
        <p class="w-full flex-grow text-sm font-bold leading-6">Origination Fee</p>
        <div class="relative mr-4 flex flex-col">
          <InputNumber
            v-model="form.actual_broker_fee"
            type="text"
            @blur="v.actual_broker_fee.$touch()"
            mode="currency"
            currency="AUD"
            locale="en-AU"
            :class="[v.actual_broker_fee.$errors.length && 'p-invalid']"
            placeholder="Origination Fee"
            :max="100000"
            :min="0"
          />
          <small
            class="p-error absolute top-full"
            id="inviteApplicantEmailError"
            >{{ v.actual_broker_fee.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
        <div class="flex w-full flex-grow flex-row">
          <Checkbox
            class="mr-2"
            @update:model-value="(value: boolean) => (form.origination_fee_financed = value)"
            input-id="origination_fee_financed"
            v-model="form.origination_fee_financed"
            :binary="true"
            :pt="{
              input: {
                class: 'w-6',
              },
            }"
          />
          <label
            for="origination_fee_financed"
            class="cursor-pointer leading-6"
            >Financed</label
          >
        </div>
      </div>

      <div class="flex flex-row items-center justify-between">
        <p class="w-full flex-grow text-sm font-bold leading-6">Lender Rebate</p>
        <div class="relative mr-4 flex flex-col">
          <InputNumber
            v-model="form.actual_lender_rebate"
            type="text"
            mode="currency"
            currency="AUD"
            locale="en-AU"
            placeholder="Lender Rebate"
            :max="10000000"
            :min="0"
          />
        </div>
        <div class="flex w-full flex-grow flex-row"></div>
      </div>
    </div>

    <div class="my-2 h-px w-full bg-gray-200"></div>

    <div class="mt-4 grid grid-cols-1 gap-5 lg:grid-cols-2">
      <div class="flex flex-row items-center justify-between">
        <p class="w-full flex-grow text-sm font-bold leading-6">Establishment Fee</p>
        <div class="relative mr-4 flex flex-col">
          <InputNumber
            v-model="form.actual_bank_fees"
            type="text"
            @blur="v.actual_bank_fees.$touch()"
            mode="currency"
            currency="AUD"
            locale="en-AU"
            :class="[v.actual_bank_fees.$errors.length && 'p-invalid']"
            placeholder="Establishment Fee"
            :max="100000"
            :min="0"
          />
          <small
            class="p-error absolute top-full"
            id="inviteApplicantEmailError"
            >{{ v.actual_bank_fees.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
        <div class="flex w-full flex-grow flex-row">
          <Checkbox
            class="mr-2"
            @update:model-value="(value: boolean) => (form.bank_fees_financed = value)"
            input-id="bank_fees_financed"
            v-model="form.bank_fees_financed"
            :binary="true"
            :pt="{
              input: {
                class: 'w-6',
              },
            }"
          />
          <label
            for="bank_fees_financed"
            class="cursor-pointer leading-6"
            >Financed</label
          >
        </div>
      </div>

      <div class="flex flex-row items-center justify-between">
        <p class="w-full flex-grow text-sm font-bold leading-6">Risk Fee</p>
        <div class="relative mr-4 flex flex-col">
          <InputNumber
            v-model="form.actual_risk_fee"
            type="text"
            @blur="v.actual_risk_fee.$touch()"
            mode="currency"
            currency="AUD"
            locale="en-AU"
            :class="[v.actual_risk_fee.$errors.length && 'p-invalid']"
            placeholder="Risk Fee"
            :max="100000"
            :min="0"
          />
          <small
            class="p-error absolute top-full"
            id="inviteApplicantEmailError"
            >{{ v.actual_risk_fee.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
        <div class="flex w-full flex-grow flex-row">
          <Checkbox
            class="mr-2"
            @update:model-value="(value: boolean) => (form.risk_fee_financed = value)"
            input-id="risk_fee_financed"
            v-model="form.risk_fee_financed"
            :binary="true"
            :pt="{
              input: {
                class: 'w-6',
              },
            }"
          />
          <label
            for="risk_fee_financed"
            class="cursor-pointer leading-6"
            >Financed</label
          >
        </div>
      </div>
    </div>

    <div class="my-4 h-px w-full bg-gray-200"></div>

    <div class="mt-4 grid grid-cols-1 gap-5 lg:grid-cols-2">
      <div
        v-if="!isPersonalOrBusiness"
        class="flex flex-row items-center justify-between"
      >
        <p class="w-full flex-grow text-sm font-bold leading-6">PPSR Fee</p>
        <div class="relative mr-4 flex flex-col">
          <InputNumber
            v-model="form.actual_ppsr_fee"
            type="text"
            @blur="v.actual_ppsr_fee.$touch()"
            mode="currency"
            currency="AUD"
            locale="en-AU"
            placeholder="PPSR Fee"
            :max="100000"
            :min="0"
          />
        </div>
        <div class="flex w-full flex-grow flex-row">
          <Checkbox
            class="mr-2"
            @update:model-value="(value: boolean) => (form.ppsr_fee_financed = value)"
            input-id="ppsr_fee_financed"
            v-model="form.ppsr_fee_financed"
            :binary="true"
            :pt="{
              input: {
                class: 'w-6',
              },
            }"
          />
          <label
            for="ppsr_fee_financed"
            class="cursor-pointer leading-6"
            >Financed</label
          >
        </div>
      </div>
      <div class="flex flex-row items-center justify-between">
        <p class="w-full flex-grow text-sm font-bold leading-6">Other Bank Fees</p>
        <div class="relative mr-4 flex flex-col">
          <InputNumber
            v-model="form.actual_other_bank_fees"
            type="text"
            mode="currency"
            currency="AUD"
            locale="en-AU"
            :max="100000"
            :min="0"
          />
        </div>
        <div class="flex w-full flex-grow flex-row">
          <Checkbox
            class="mr-2"
            @update:model-value="(value: boolean) => (form.other_bank_fees_financed = value)"
            input-id="other_bank_fees_financed"
            v-model="form.other_bank_fees_financed"
            :binary="true"
            :pt="{
              input: {
                class: 'w-6',
              },
            }"
          />
          <label
            for="other_bank_fees_financed"
            class="cursor-pointer leading-6"
            >Financed</label
          >
        </div>
      </div>
    </div>

    <div class="my-4 h-px w-full bg-gray-200"></div>

    <div class="mb-4 mt-4 grid grid-cols-1 gap-5 lg:grid-cols-2">
      <div class="flex flex-row items-center justify-between">
        <p class="text-md font-bold">Total Financed Fees:</p>
        <p class="text-right text-lg font-bold">{{ totalFinancedFees }}</p>
      </div>
      <div class="flex flex-row items-center justify-between">
        <p class="text-md font-bold">Total Upfront Fees:</p>
        <p class="text-right text-lg font-bold">{{ totalUpfrontFees }}</p>
      </div>
    </div>

    <p class="text-xl font-bold">Payout</p>
    <div class="grid grid-cols-1 gap-5 md:grid-cols-4">
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Payout Quote</p>
        <InputNumber
          v-model="form.payout_quote"
          type="text"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :max="100000"
          :min="0"
        />
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Payout Expiry</p>
        <VueDatePicker
          id="nodifi-datepicker"
          v-model="form.payout_expiry"
          format="dd/MM/yyyy"
          auto-apply
          :enable-time-picker="false"
          :min-date="new Date()"
          @update:model-value="(value: string) => (form.payout_expiry = formatDate('yyyy-MM-dd', value))"
        >
        </VueDatePicker>
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Actual Payout Date</p>
        <VueDatePicker
          id="nodifi-datepicker"
          v-model="form.actual_early_payout_date"
          format="dd/MM/yyyy"
          auto-apply
          :enable-time-picker="false"
          @update:model-value="(value: string) => (form.actual_early_payout_date = formatDate('yyyy-MM-dd', value))"
        >
        </VueDatePicker>
      </div>
      <div></div>
    </div>

    <div class="mt-4 flex w-full flex-col">
      <p class="text-xl font-bold">Lender Notes</p>
      <Editor
        ref="editorField"
        v-model="form.notes"
        editor-style="height: 220px"
        @load="editorLoad"
      />
    </div>

    <template #footer>
      <Divider unstyled />
      <div class="flex w-full items-center justify-end p-6 pt-0">
        <Button
          class="!w-32"
          label="Cancel"
          outlined
          @click="emits('close')"
        />
        <Button
          :disabled="v.actual_lender_id.$error"
          class="!w-32 !px-10"
          label="Save"
          @click="handleSubmit"
        />
      </div>
    </template>
  </Dialog>
</template>
<style scoped>
  #nodifi-datepicker {
    --dp-border-radius: 6px;
    --dp-input-padding: 0.65rem;
    --dp-input-icon-padding: 12px;
  }
</style>
