<script setup lang="ts">
import InputMask from 'primevue/inputmask';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';

defineProps<{
  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  form: any;
}>();

defineEmits<{
  (e: 'update:firstName', value: string): void;
  (e: 'update:lastName', value: string): void;
  (e: 'update:mobile', value: string): void;
  (e: 'update:otherPhone', value: string): void;
  (e: 'update:email', value: string): void;
  (e: 'update:notes', value: string): void;
}>();
</script>

<template>
  <div class="h-full w-full">
    <div class="mx-auto flex h-full max-w-2xl flex-col">
      <div class="col-span-12 grid gap-x-6 px-6 md:grid-cols-12">
        <div class="col-span-12 mb-4 text-2xl text-primary-400">Customer Details</div>
        <div class="col-span-6">
          <label class="font-medium" for="person_1_first_name">First Name</label>
          <div class="mt-2">
            <InputText
              class="w-full"
              :class="[form.errors['person_1_first_name'] && 'p-invalid']"
              id="person-1-first-name"
              type="text"
              :model-value="form['person_1_first_name']"
              @update:model-value="$emit('update:firstName', $event)"
              @blur="form.validate('person_1_first_name')"
            />
            <small class="p-error" id="input-error">{{ form.errors['person_1_first_name'] || '&nbsp;' }}</small>
          </div>
        </div>
        <div class="col-span-6">
          <label class="font-medium" for="person_1_last_name">Last Name</label>
          <div class="mt-2">
            <InputText
              class="w-full"
              :class="[form.errors['person_1_last_name'] && 'p-invalid']"
              id="person-1-last-name"
              type="text"
              :model-value="form['person_1_last_name']"
              @update:model-value="$emit('update:lastName', $event)"
              @blur="form.validate('person_1_last_name')"
            />
            <small class="p-error" id="person-1-last-name-error">{{
              form.errors['person_1_last_name'] || '&nbsp;'
            }}</small>
          </div>
        </div>
        <div class="col-span-6">
          <label class="font-medium" for="person-1-mobile">Mobile Number</label>
          <div class="mt-2">
            <InputMask
              class="w-full"
              :class="[form.errors['person_1_mobile'] && 'p-invalid']"
              id="last-name"
              mask="9999 999 999"
              :unmask="true"
              slot-char=""
              placeholder="04xx xxx xxx"
              :auto-clear="false"
              :model-value="form['person_1_mobile']"
              @update:model-value="$emit('update:mobile', $event)"
              @blur="form.validate('person_1_mobile')"
            />
            <small class="p-error" id="person-1-mobile-error">{{ form.errors['person_1_mobile'] || '&nbsp;' }}</small>
          </div>
        </div>
        <div class="col-span-6">
          <label class="font-medium" for="person-1-other-phone">Other Contact Number</label>
          <div class="mt-2">
            <InputText
              class="w-full"
              :class="[form.errors['person_1_other_phone'] && 'p-invalid']"
              id="person-1-other-phone"
              type="text"
              :model-value="form['person_1_other_phone']"
              @update:model-value="$emit('update:otherPhone', $event)"
              @blur="form.validate('person_1_other_phone')"
            />
            <small class="p-error" id="person-1-other-phone-error">{{
              form.errors['person_1_other_phone'] || '&nbsp;'
            }}</small>
          </div>
        </div>
        <div class="col-span-6">
          <label class="font-medium" for="person-1-email">Email</label>
          <div class="mt-2">
            <InputText
              class="w-full"
              :class="[form.errors['person_1_email'] && 'p-invalid']"
              id="person-1-email"
              type="text"
              :model-value="form['person_1_email']"
              @update:model-value="$emit('update:email', $event)"
              @blur="form.validate('person_1_email')"
            />
            <small class="p-error" id="person-1-email-error">{{ form.errors['person_1_email'] || '&nbsp;' }}</small>
          </div>
        </div>
        <div class="col-span-12">
          <label class="font-medium" for="notes">Submission Notes</label>
          <div class="mt-2">
            <Textarea
              class="w-full"
              :class="[form.errors['notes'] && 'p-invalid']"
              id="notes"
              type="text"
              auto-resize
              rows="4"
              :model-value="form.notes"
              @update:model-value="$emit('update:notes', $event)"
              @blur="form.validate('notes')"
            />
            <div class="flex">
              <small class="p-error" id="notes-error">{{ form.errors.notes || '&nbsp;' }}</small>
              <small class="ml-auto" id="submission-notes-counter"
                >{{ form.notes ? form.notes.length : 0 }} / 100</small
              >
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
