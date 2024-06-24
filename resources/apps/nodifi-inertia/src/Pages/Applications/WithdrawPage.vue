<script setup lang="ts">
import { Title } from '@/Components';
import PageContainer from '@/Components/Layout/PageContainer.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import useVuelidate from '@vuelidate/core';
import { helpers, required } from '@vuelidate/validators';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Textarea from 'primevue/textarea';
import { reactive } from 'vue';

const props = defineProps<{
  application: App.Data.Applications.ApplicationListData;
}>();

const form = reactive({
  message: '',
});

const v = useVuelidate(
  {
    message: { required: helpers.withMessage('Please enter a withdrawal message.', required) },
  },
  form
);

function onReturnToMyApps() {
  router.visit(route('inertia.applications.submissions'));
}

async function onWithdrawApplication() {
  if (await v.value.$validate()) {
    useForm(form).submit(
      'post',
      route('inertia.applications.withdraw', {
        application: props.application.guid,
      })
    );
  }
}
</script>

<template>
  <Head title="Withdraw Application" />

  <Title page="My App" :sub-page="application.name">
    <template #actions>
      <div class="flex items-end justify-end gap-x-2">
        <Button @click="onReturnToMyApps" id="withdrawApplicationGoBack" outlined label="Return to MyApps" />
        <Button @click="onWithdrawApplication" id="withdrawApplicationSubmit" label="Withdraw Application" />
      </div>
    </template>
  </Title>

  <PageContainer>
    <label class="font-medium" for="withdrawApplicationMessage">Withdrawal Message</label>
    <div class="mt-2">
      <Textarea
        v-model="form.message"
        id="withdrawApplicationMessage"
        rows="10"
        class="w-full"
        :class="[v.message.$errors.length && 'p-invalid']"
        placeholder="Some notes regarding why you'd like to withdraw this application."
        @blur="v.message.$touch()"
      />
      <small class="p-error">{{ v.message.$errors[0]?.$message || '&nbsp;' }}</small>
    </div>
  </PageContainer>
</template>
