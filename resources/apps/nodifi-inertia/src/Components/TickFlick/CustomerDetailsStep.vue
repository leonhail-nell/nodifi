<script setup lang="ts">
  import { CustomerDetailsStepValidator } from '@/Constants';
  import { validEmail } from '@/Rules/validEmail';
  import { useVuelidate } from '@vuelidate/core';
  import { helpers, maxLength, minLength, required } from '@vuelidate/validators';
  import InputMask from 'primevue/inputmask';
  import InputText from 'primevue/inputtext';
  import Textarea from 'primevue/textarea';
  import { toRefs } from 'vue';

  const rules = {
    firstname: { required: helpers.withMessage('Please enter your firstname.', required) },
    lastname: { required: helpers.withMessage('Please enter your lastname.', required) },
    mobile: {
      required: helpers.withMessage('Please your mobile number.', required),
      minLength: helpers.withMessage('Please enter a 10 digit mobile number.', minLength(10)),
      maxLength: helpers.withMessage('Please your mobile number.', maxLength(10)),
    },
    otherPhone: [],
    email: {
      required: helpers.withMessage('Please your email address.', required),
      validEmail: helpers.withMessage('Please enter a valid email address.', validEmail),
    },
    notes: {
      required: helpers.withMessage('Please enter submission notes between 100 and 500 characters.', required),
      minLength: helpers.withMessage('Please enter submission notes between 100 and 500 characters.', minLength(100)),
      maxLength: helpers.withMessage('Please enter submission notes between 100 and 500 characters.', maxLength(500)),
    },
  };

  const props = defineProps<{
    firstname?: string;
    lastname?: string;
    mobile?: string;
    otherPhone?: string;
    email?: string;
    notes?: string;
  }>();

  const { firstname, lastname, mobile, otherPhone, email, notes } = toRefs(props);

  const v = useVuelidate(
    rules,
    {
      firstname,
      lastname,
      mobile,
      otherPhone,
      email,
      notes,
    },
    { $registerAs: CustomerDetailsStepValidator }
  );

  defineEmits<{
    (e: 'update:firstname', value?: string): void;
    (e: 'update:lastname', value?: string): void;
    (e: 'update:mobile', value?: string): void;
    (e: 'update:otherPhone', value?: string): void;
    (e: 'update:email', value?: string): void;
    (e: 'update:notes', value?: string): void;
  }>();
</script>

<template>
  <div class="mb-5 w-full">
    <div class="mx-auto flex h-full max-w-3xl flex-col">
      <div class="col-span-12 grid gap-x-6 md:grid-cols-12">
        <div class="col-span-12 mb-4 text-xl font-semibold text-neutral-800">Customer Details</div>
        <div class="col-span-6">
          <label
            class="font-medium"
            for="person_1_first_name"
            >First Name</label
          >
          <div class="mt-2">
            <InputText
              :model-value="firstname"
              @update:model-value="$emit('update:firstname', $event)"
              class="w-full"
              :class="[v.firstname.$errors.length && 'p-invalid']"
              id="tnfFirstname"
              type="text"
              @blur="v.firstname.$touch()"
            />
            <small
              class="p-error"
              id="input-error"
              >{{ v.firstname.$errors[0]?.$message || '&nbsp;' }}</small
            >
          </div>
        </div>
        <div class="col-span-6">
          <label
            class="font-medium"
            for="person_1_last_name"
            >Last Name</label
          >
          <div class="mt-2">
            <InputText
              :model-value="lastname"
              @update:model-value="$emit('update:lastname', $event)"
              class="w-full"
              :class="[v.lastname.$errors.length && 'p-invalid']"
              id="tnfLastname"
              type="text"
              @blur="v.lastname.$touch()"
            />
            <small
              class="p-error"
              id="person-1-last-name-error"
              >{{ v.lastname.$errors[0]?.$message || '&nbsp;' }}</small
            >
          </div>
        </div>
        <div class="col-span-6">
          <label
            class="font-medium"
            for="person-1-mobile"
            >Mobile Number</label
          >
          <div class="mt-2">
            <InputMask
              :model-value="mobile"
              @update:model-value="$emit('update:mobile', $event)"
              class="w-full"
              :class="[v.mobile.$errors.length && 'p-invalid']"
              id="tnfMobileNumber"
              mask="9999 999 999"
              :unmask="true"
              slot-char=""
              placeholder="04xx xxx xxx"
              :auto-clear="false"
              @blur="v.mobile.$touch()"
            />
            <small
              class="p-error"
              id="person-1-mobile-error"
              >{{ v.mobile.$errors[0]?.$message || '&nbsp;' }}</small
            >
          </div>
        </div>
        <div class="col-span-6">
          <label
            class="font-medium"
            for="person-1-other-phone"
            >Other Contact Number</label
          >
          <div class="mt-2">
            <InputText
              :model-value="otherPhone"
              @update:model-value="$emit('update:otherPhone', $event)"
              :class="[v.otherPhone.$errors.length && 'p-invalid']"
              class="w-full"
              id="tnfOtherPhoneNumber"
              type="text"
              @blur="v.otherPhone.$touch()"
            />
            <small
              class="p-error"
              id="person-1-other-phone-error"
              >{{ v.otherPhone.$errors[0]?.$message || '&nbsp;' }}</small
            >
          </div>
        </div>
        <div class="col-span-12">
          <label
            class="font-medium"
            for="person-1-email"
            >Email</label
          >
          <div class="mt-2">
            <InputText
              :model-value="email"
              @update:model-value="$emit('update:email', $event)"
              class="w-full"
              :class="[v.email.$errors.length && 'p-invalid']"
              id="tnfEmail"
              type="text"
              @blur="v.email.$touch()"
            />
            <small
              class="p-error"
              id="person-1-email-error"
              >{{ v.email.$errors[0]?.$message || '&nbsp;' }}</small
            >
          </div>
        </div>
        <div class="col-span-12">
          <label
            class="font-medium"
            for="notes"
            >Submission Notes</label
          >
          <div class="mt-2">
            <Textarea
              :model-value="notes"
              @update:model-value="$emit('update:notes', $event)"
              class="w-full resize-none"
              :class="[v.notes.$errors.length && 'p-invalid']"
              id="tnfNotes"
              type="text"
              :auto-resize="false"
              rows="4"
              @blur="v.notes.$touch()"
            />
            <div class="flex">
              <small
                class="p-error"
                id="notes-error"
                >{{ v.notes.$errors[0]?.$message || '&nbsp;' }}</small
              >
              <small
                class="ml-auto"
                id="submission-notes-counter"
                >{{ notes ? notes.length : 0 }} / 100</small
              >
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
