<script setup lang="ts">
import { useHttp } from '@/Composables';
import { ApplicationInertia } from '@/Constants';
import {
  NodifiEnumValuesAppLoanType,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesPaymentTerm,
  NodifiEnumValuesSaleType,
} from '@/Types';
import { useForm } from '@inertiajs/vue3';
import useVuelidate from '@vuelidate/core';
import { helpers, required } from '@vuelidate/validators';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import Divider from 'primevue/divider';
import Dropdown from 'primevue/dropdown';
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

const isPersonalOrBusiness = computed(
  () =>
    props.application.type === (NodifiEnumValuesAppLoanType.PersonalLoan || NodifiEnumValuesAppLoanType.BusinessFunding)
);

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
    actual_balloon: {
      required: helpers.withMessage('Please enter a Balloon.', required),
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
    actual_ppsr_fee: {
      required: helpers.withMessage('Please enter a PPSR Fee.', required),
    },
    sale_type: {
      required: helpers.withMessage('Please select a Sale Type.', required),
    },
    actual_required_loan_amount: {
      required: helpers.withMessage('Please enter a Required Loan Amount.', required),
    },
    personal_loan_reason: {
      required: helpers.withMessage('Please enter a Loan Reason.', required),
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
      <p class="mr-10 text-3xl font-bold">Edit Loan Details</p>
    </template>
    <p class="text-xl font-bold">Loan Specific Details</p>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_lender_id.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_lender_reference.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_term_months.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
      <div v-if="!isPersonalOrBusiness" class="flex flex-col">
        <p class="text-sm font-bold leading-6">Balloon</p>
        <InputNumber
          v-model="form.actual_balloon"
          @blur="v.actual_balloon.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_balloon.$errors.length && 'p-invalid']"
          placeholder="Balloon"
          :max="100000"
          :min="0"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_balloon.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_customer_rate.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_base_rate.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_broker_fee.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_payment_frequency.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_payment_terms.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_monthly_payments.$errors[0]?.$message || '&nbsp;'
        }}</small>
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
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_account_fee.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
    </div>
    <p class="text-xl font-bold">Fees and Requirements</p>
    <div class="mt-4 grid grid-cols-3 gap-5 md:grid-cols-4">
      <div v-if="!isPersonalOrBusiness" class="flex flex-col">
        <p class="text-sm font-bold leading-6">Sale Type</p>
        <Dropdown
          v-model="form.sale_type"
          class="w-full"
          :options="saleTypeOptions"
          option-label="value"
          option-value="id"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{ v.sale_type.$errors[0]?.$message || '&nbsp;' }}</small>
      </div>
      <div v-else class="flex flex-col">
        <p class="text-sm font-bold leading-6">Required Loan Amount</p>
        <InputNumber
          v-model="form.actual_required_loan_amount"
          type="text"
          @blur="v.actual_required_loan_amount.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_required_loan_amount.$errors.length && 'p-invalid']"
          placeholder="Required Loan Amount"
          :max="100000"
          :min="0"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_required_loan_amount.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
      <div v-if="isPersonalOrBusiness" class="flex flex-col">
        <p class="text-sm font-bold leading-6">Loan Reason</p>
        <InputText
          v-model="form.personal_loan_reason"
          type="text"
          @blur="v.personal_loan_reason.$touch()"
          class="w-full"
          :class="[v.personal_loan_reason.$errors.length && 'p-invalid']"
          placeholder="Loan Reason"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.personal_loan_reason.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
      <div v-else></div>
      <div></div>
      <div></div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Origination Fee</p>
        <InputNumber
          v-model="form.actual_broker_fee"
          type="text"
          @blur="v.actual_broker_fee.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_broker_fee.$errors.length && 'p-invalid']"
          placeholder="Origination Fee"
          :max="100000"
          :min="0"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_broker_fee.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Establishment Fee</p>
        <InputNumber
          v-model="form.actual_bank_fees"
          type="text"
          @blur="v.actual_bank_fees.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_bank_fees.$errors.length && 'p-invalid']"
          placeholder="Establishment Fee"
          :max="100000"
          :min="0"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_bank_fees.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">Risk Fee</p>
        <InputNumber
          v-model="form.actual_risk_fee"
          type="text"
          @blur="v.actual_risk_fee.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_risk_fee.$errors.length && 'p-invalid']"
          placeholder="Risk Fee"
          :max="100000"
          :min="0"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_risk_fee.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
      <div class="flex flex-col">
        <p class="text-sm font-bold leading-6">PPSR Fee</p>
        <InputNumber
          v-model="form.actual_ppsr_fee"
          type="text"
          @blur="v.actual_ppsr_fee.$touch()"
          class="w-full"
          mode="currency"
          currency="AUD"
          locale="en-AU"
          :class="[v.actual_ppsr_fee.$errors.length && 'p-invalid']"
          placeholder="PPSR Fee"
          :max="100000"
          :min="0"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{
          v.actual_ppsr_fee.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
    </div>
    <template #footer>
      <Divider unstyled />
      <div class="flex w-full items-center justify-end p-6 pt-0">
        <Button class="!w-32" label="Cancel" outlined @click="emits('close')" />
        <Button :disabled="v.actual_lender_id.$error" class="!w-32 !px-10" label="Save" @click="handleSubmit" />
      </div>
    </template>
  </Dialog>
</template>
