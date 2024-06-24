<script setup lang="ts">
import { GroupLogo, Logo } from '@/Components/Common';
import { type LogoType } from '@/Services/logo';
import { StepNames } from '@/Types/MyLeadGenerator';
import useVuelidate from '@vuelidate/core';
import { helpers, email as isValidEmail, maxLength, minLength, required } from '@vuelidate/validators';
import Button from 'primevue/button';
import Checkbox from 'primevue/checkbox';
import InputMask from 'primevue/inputmask';
import InputText from 'primevue/inputtext';
import { ref } from 'vue';

const props = defineProps<{
  title: string;
  isComplete: boolean;
  logoFallback: LogoType;
  logoUrl?: string;
  loanPurpose?: string;
  target?: string;
  companyName?: string;
}>();

const emits = defineEmits<{
  (e: 'onClickStartNewQuote'): void;
}>();

const firstName = ref<string>();
const lastName = ref<string>();
const mobile = ref<string>();
const email = ref<string>();
const privacy = ref<boolean>();

const rules = {
  firstName: { required: helpers.withMessage('Please enter your first name.', required) },
  lastName: { required: helpers.withMessage('Please enter your last name.', required) },
  mobile: {
    required: helpers.withMessage('Please enter your mobile number.', required),
    minLength: helpers.withMessage('Please enter a 10 digit mobile number.', minLength(10)),
    maxLength: helpers.withMessage('Please enter your mobile number.', maxLength(10)),
    regex: helpers.withMessage('Please enter a valid mobile number', helpers.regex(/^04\d{8}$/)),
  },
  email: {
    required: helpers.withMessage('Please enter your email address.', required),
    email: helpers.withMessage('Please enter a valid email address.', isValidEmail),
  },
  privacy: {
    required: helpers.withMessage('Please accept the privacy policy.', required),
  },
};

const v = useVuelidate(
  rules,
  {
    firstName,
    lastName,
    mobile,
    email,
    privacy,
  },
  { $registerAs: StepNames.yourDetails }
);
</script>

<template>
  <div class="nd-w-full">
    <div class="nd-flex nd-flex-col nd-items-center nd-w-full">
      <h1 v-if="!isComplete" class="nd-mb-5 nd-text-3xl nd-font-bold nd-leading-10 nd-text-primary-500">
        {{ title }}
      </h1>
      <div
        v-if="props.target === 'Submit as Tick n Flick then Invite' || props.target === 'Invite Applicant'"
        class="nd-text-left nd-flex nd-flex-col nd-space-y-5 nd-max-w-xl nd-text-center nd-mb-8"
      >
        <div>
          Once you submit your details a link will be sent to your email to complete additional information required for
          the application process.
        </div>
        <div>You will also receive an SMS with a link to digitally sign a privacy disclosure statement.</div>
      </div>
      <div v-else class="nd-text-left nd-flex nd-flex-col nd-space-y-5 nd-max-w-xl nd-text-center nd-mb-8">
        <div>Please add your details so we can get in contact with you to continue the application process.</div>
      </div>
      <div v-if="!isComplete" class="nd-w-full">
        <div class="nd-grid nd-w-full @3xl:nd-grid-cols-2 nd-gap-3 nd-mb-6">
          <div class="nd-w-full">
            <div class="nd-mb-3 nd-text-center nd-font-semibold">First Name</div>
            <InputText
              v-model="firstName"
              class="nd-w-full"
              :class="[v.firstName.$errors.length && 'p-invalid']"
              @blur="v.firstName.$touch"
            />
            <small class="p-error" id="input-error">{{ v.firstName.$errors[0]?.$message || '&nbsp;' }}</small>
          </div>
          <div class="nd-w-full">
            <div class="nd-mb-3 nd-text-center nd-font-semibold">Last Name</div>
            <InputText
              v-model="lastName"
              class="nd-w-full"
              :class="[v.lastName.$errors.length && 'p-invalid']"
              @blur="v.lastName.$touch"
            />
            <small class="p-error" id="input-error">{{ v.lastName.$errors[0]?.$message || '&nbsp;' }}</small>
          </div>
          <div class="nd-w-full">
            <div class="nd-mb-3 nd-text-center nd-font-semibold">Mobile</div>
            <InputMask
              v-model="mobile"
              mask="9999999999"
              slot-char=""
              class="nd-w-full"
              :class="[v.mobile.$errors.length && 'p-invalid']"
              @blur="v.mobile.$touch"
            />
            <small class="p-error" id="input-error">{{ v.mobile.$errors[0]?.$message || '&nbsp;' }}</small>
          </div>
          <div class="nd-w-full">
            <div class="nd-mb-3 nd-text-center nd-font-semibold">Email</div>
            <InputText
              v-model="email"
              class="nd-w-full"
              :class="[v.email.$errors.length && 'p-invalid']"
              @blur="v.email.$touch"
            />
            <small class="p-error" id="input-error">{{ v.email.$errors[0]?.$message || '&nbsp;' }}</small>
          </div>
        </div>
        <div class="nd-tw-full">
          <Checkbox v-model="privacy" name="privacy" :binary="true" />
          <label class="ml-2" for="privacy"
            >&nbsp;By submitting this form I am accepting the Terms and Conditions and
            <a
              target="_blank"
              href="https://broker.loanmarket.com.au/media/1wbljys0/lmg-consumer-privacy-policy-aug-2021-1.pdf"
              >Privacy Policy</a
            >
            for this website.</label
          >
          <small class="p-error" id="input-error">{{ v.privacy.$errors[0]?.$message || '&nbsp;' }}</small>
        </div>
      </div>
      <div v-else class="nd-min-h-96 nd-flex nd-flex-col">
        <div class="nd-grow nd-grid nd-place-content-center">
          <div v-if="props.target === 'Submit as Tick n Flick then Invite' || props.target === 'Invite Applicant'">
            <div class="nd-mb-10 nd-text-5xl nd-font-bold nd-leading-10 nd-text-primary-500 nd-text-center">
              Account Setup Link Sent
            </div>
            <div class="nd-text-left nd-flex nd-flex-col nd-space-y-5 nd-max-w-lg">
              <div>Please check your emails to continue the application process</div>
              <div>
                Once you have completed the application a member from our trusted
                {{ loanPurpose?.toLowerCase() }} finance team at LMG Asset Finance, will reach out to you regarding next
                steps for your loan approval.
              </div>
              <div>
                <div class="nd-overflow-hidden nd-w-32 nd-flex">
                  <GroupLogo :fallback="logoFallback" :logo-url="logoUrl" />
                </div>
              </div>
              <div>
                <div>Powered by</div>
                <div class="nd-overflow-hidden nd-w-32 nd-flex">
                  <Logo logo="lmgaf" />
                </div>
              </div>
            </div>
          </div>
          <div v-else>
            <div class="nd-mb-10 nd-text-5xl nd-font-bold nd-leading-10 nd-text-primary-500 nd-text-center">
              Thank You, {{ firstName }}!
            </div>
            <div class="nd-text-left nd-text-center nd-flex nd-flex-col nd-space-y-5 nd-max-w-lg">
              <div>We'll get to work on helping you secure those funds.</div>
              <div>
                Once we have reviewed your request a member of our team will reach out to you to continue the
                application process.
              </div>
            </div>
          </div>
        </div>
        <div class="nd-flex nd-justify-center">
          <Button label="Start New Quote" @click="emits('onClickStartNewQuote')" />
        </div>
        <div class="nd-flex nd-mt-12 nd-justify-between nd-items-center">
          <div>
            <div class="nd-overflow-hidden nd-w-36 nd-flex">
              <GroupLogo :fallback="logoFallback" :logo-url="logoUrl" />
            </div>
          </div>
          <div>
            <div class="nd-text-xs nd-mb-1">Powered by</div>
            <div class="nd-overflow-hidden nd-w-36 nd-flex">
              <Logo logo="lmgaf" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
