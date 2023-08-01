<script setup lang="ts">
import { GroupLogo, SettingsTabs } from '@/Components/Common';
import useSharedData from '@/Composables/useSharedData';
import { UserSettingsPages } from '@/Constants/Settings';
import { validHex } from '@/Rules/validHex';
import { isLogo } from '@/Services/logo';
import { Head, router, useForm } from '@inertiajs/vue3';
import useVuelidate from '@vuelidate/core';
import { between, helpers, minLength, required } from '@vuelidate/validators';
import { sortBy } from 'lodash';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import ColorPicker from 'primevue/colorpicker';
import Dropdown from 'primevue/dropdown';
import FileUpload, { FileUploadUploaderEvent } from 'primevue/fileupload';
import InputMask from 'primevue/inputmask';
import InputNumber from 'primevue/inputnumber';
import MultiSelect from 'primevue/multiselect';
import Textarea from 'primevue/textarea';
import { onBeforeMount, ref } from 'vue';

const { user, tenant } = useSharedData();

const props = defineProps<{
  lenders: App.Data.Applications.LenderData[];
  accessibleGroups: App.Data.Groups.GroupData[];
  group: { groupData: App.Data.Groups.GroupData; widgetScript: string };
  widgetScript?: string;
}>();

const isLoading = ref(false);
const selectedGroup = ref(props.group.groupData);

const widgetTargets: Array<App.Enums.Widget.Target> = ['Submit as Tick n Flick'];

onBeforeMount(() => {
  setColours(props.group.groupData);
  topSixLendersForm.lenders = props.group.groupData.topSixLenders ?? [];
  widgetForm.origination_fee = props.group.groupData.widget?.originationFee ?? null;
  widgetForm.customer_discount_rate = props.group.groupData.widget?.customerDiscountRate ?? null;
  widgetForm.target = props.group.groupData.widget?.target ?? 'Invite Applicant';
});

function onSelectGroup(selectedGroup: App.Data.Groups.GroupData) {
  setColours(selectedGroup);
  topSixLendersForm.lenders = selectedGroup.topSixLenders;
  widgetForm.origination_fee = selectedGroup.widget?.originationFee ?? null;
  widgetForm.customer_discount_rate = selectedGroup.widget?.customerDiscountRate ?? null;
  widgetForm.target = selectedGroup.widget?.target ?? 'Invite Applicant';

  router.visit(route('inertia.settings.group', selectedGroup.id), {
    method: 'get',
    preserveScroll: true,
    preserveState: true,
    only: ['widgetScript'],
  });
}

const topSixLendersRules = {
  lenders: {
    minLength: helpers.withMessage('Please select six lenders', minLength(6)),
  },
};

const topSixLendersForm = useForm<{ lenders: App.Data.Applications.LenderData[] | [] }>({
  lenders: [],
});

const vTopSixLendersForm = useVuelidate(topSixLendersRules, topSixLendersForm);

async function onSaveLenders() {
  if (!(await vTopSixLendersForm.value.$validate())) {
    return;
  }
  topSixLendersForm.put(route('inertia.settings.group.top-six-lenders.update', selectedGroup.value.id), {
    preserveScroll: true,
    onStart: () => (isLoading.value = true),
    onSuccess: () => (isLoading.value = false),
  });
}

const themeFormRules = {
  primary_colour: {
    validHex: helpers.withMessage('Please enter a valid hex code', validHex),
  },
  secondary_colour: {
    validHex: helpers.withMessage('Please enter a valid hex code', validHex),
  },
  tertiary_colour: {
    validHex: helpers.withMessage('Please enter a valid hex code', validHex),
  },
};

const themeForm = useForm({
  primary_colour: '',
  secondary_colour: '',
  tertiary_colour: '',
});

const vTheme = useVuelidate(themeFormRules, themeForm);

const widgetFormRules = {
  origination_fee: {
    between: helpers.withMessage('Please enter an amount between 0 and 8000', between(0, 8000)),
    required: helpers.withMessage('Please enter a origination fee', required),
  },
  customer_discount_rate: {
    between: helpers.withMessage('Please enter a customer discount rate between 0 and 2%', between(0, 2)),
    required: helpers.withMessage('Please enter a customer discount rate', required),
  },
};

const widgetForm = useForm<{
  origination_fee: number | null;
  customer_discount_rate: number | null;
  target: App.Enums.Widget.Target | null;
}>({
  origination_fee: null,
  customer_discount_rate: null,
  target: null,
});

const vWidget = useVuelidate(widgetFormRules, widgetForm);

function setColours(group?: App.Data.Groups.GroupData): void {
  if (!group || (!group.primaryColour && !group.secondaryColour && !group.tertiaryColour)) {
    setTenantColours();
    return;
  }

  if (group && group.primaryColour && group.secondaryColour && group.tertiaryColour) {
    themeForm.primary_colour = group.primaryColour;
    themeForm.secondary_colour = group.secondaryColour;
    themeForm.tertiary_colour = group.tertiaryColour;
    return;
  }
}

function setTenantColours() {
  themeForm.primary_colour = tenant.theme.primaryColour;
  themeForm.secondary_colour = tenant.theme.secondaryColour;
  themeForm.tertiary_colour = tenant.theme.tertiaryColour;
  return;
}

function onResetColours() {
  themeForm
    .transform(() => {
      return { primary_colour: null, secondary_colour: null, tertiary_colour: null };
    })
    .put(route('inertia.settings.group.theme.update', selectedGroup.value.id), {
      preserveScroll: true,
      onStart: () => (isLoading.value = true),
      onSuccess: () => {
        isLoading.value = false;
        setColours();
      },
    });
}

async function onUpdateColours() {
  if (!(await vTheme.value.$validate())) {
    return;
  }
  themeForm.put(route('inertia.settings.group.theme.update', selectedGroup.value?.id), {
    preserveScroll: true,
    only: ['groups'],
    onStart: () => (isLoading.value = true),
    onSuccess: () => (isLoading.value = false),
  });
}

async function onUploadLogo(event: FileUploadUploaderEvent) {
  if (Array.isArray(event.files)) {
    const file = event.files[0];
    if (file) {
      router.post(
        route('inertia.settings.group.logo.store', selectedGroup.value?.id),
        {
          logo: event.files[0],
        },
        {
          preserveScroll: true,
          onStart: () => (isLoading.value = true),
          onSuccess: () => (isLoading.value = false),
        }
      );
    }
  }
}

function onResetLogo() {
  if (selectedGroup.value?.logoUrl) {
    router.delete(route('inertia.settings.group.logo.destroy', selectedGroup.value?.id), {
      preserveScroll: true,
      onStart: () => (isLoading.value = true),
      onSuccess: () => (isLoading.value = false),
    });
  }
}

async function onUpdateWidgetSettings() {
  if (!(await vWidget.value.$validate())) {
    return;
  }
  widgetForm.put(route('inertia.settings.group.widget.update', selectedGroup.value?.id), {
    preserveScroll: true,
    only: ['groups'],
    onStart: () => (isLoading.value = true),
    onSuccess: () => (isLoading.value = false),
  });
}
</script>

<template>
  <div>
    <Head title="Group Settings" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <div class="col-span-12">
        <div class="text-xl font-bold uppercase tracking-widest text-primary-400">Settings</div>
        <div class="text-4xl font-bold text-gray-800">User</div>
      </div>

      <div class="col-span-12 mb-10 rounded-md bg-white p-6 drop-shadow-md">
        <SettingsTabs :selected="UserSettingsPages.Group" />

        <div
          class="mx-auto grid max-w-6xl grid-cols-1 gap-x-8 gap-y-10 divide-y divide-gray-100 px-4 pt-6 sm:px-6 md:grid-cols-4 lg:px-8"
        >
          <!-- SELECT A GROUP -->
          <div class="col-span-4 grid max-w-7xl grid-cols-1 gap-x-8 gap-y-6 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
              <h2 class="text-base font-semibold leading-7 text-black">Select Group</h2>
              <p class="mt-1 text-sm leading-6 text-gray-400">
                The settings will be applied for all users associated with the group.
              </p>
            </div>

            <div class="md:col-span-1">
              <Dropdown
                class="w-full"
                v-model="selectedGroup"
                :options="accessibleGroups"
                option-label="name"
                @update:model-value="onSelectGroup"
              />
            </div>
          </div>

          <!-- TOP SIX LENDERS -->
          <div class="col-span-4 grid max-w-7xl grid-cols-1 gap-x-8 gap-y-6 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
              <h2 class="text-base font-semibold leading-7 text-black">Top Six Lenders</h2>
              <p class="mt-1 text-sm leading-6 text-gray-400">
                Pick your top six lenders to be displayed on compliance documents.
              </p>
            </div>

            <div class="md:col-span-2">
              <MultiSelect
                filter
                v-model="topSixLendersForm.lenders"
                display="chip"
                :options="sortBy(lenders, ['name'])"
                option-label="name"
                placeholder="Select Lender"
                :max-selected-labels="6"
                :selection-limit="6"
                :show-toggle-all="false"
                class="w-full"
                :class="[vTopSixLendersForm.lenders.$errors[0]?.$message && 'p-invalid']"
              />
              <small class="p-error mt-2" id="preferred-lenders-error">{{
                vTopSixLendersForm.lenders.$errors[0]?.$message || '&nbsp;'
              }}</small>
            </div>

            <div class="col-span-full">
              <div class="col-span-3 flex flex-row-reverse">
                <div class="flex gap-x-4">
                  <Button
                    :disabled="isLoading"
                    class="!ml-auto"
                    outline
                    plain
                    label="Save Lenders"
                    @click="onSaveLenders"
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- GROUP COLOUR SETTINGS -->
          <div class="col-span-4 grid max-w-7xl grid-cols-1 gap-x-8 gap-y-6 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
              <h2 class="text-base font-semibold leading-7 text-black">Colour Settings</h2>
              <p class="mt-1 text-sm leading-6 text-gray-400">
                Update your theme colours for all users associated with the selected group.
              </p>
            </div>

            <div class="md:col-span-2">
              <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-3">
                <div class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Primary Colour</label>
                  <div class="col-span-3 mt-2 flex items-end">
                    <div class="flex flex-col">
                      <InputMask
                        v-model="themeForm.primary_colour"
                        :class="[vTheme.primary_colour.$errors[0]?.$message && 'p-invalid']"
                        mask="#******"
                        slot-char=" "
                        :auto-clear="false"
                        @blur="vTheme.primary_colour.$touch"
                      ></InputMask>
                      <small class="p-error" id="select-group-error">{{
                        vTheme.primary_colour.$errors[0]?.$message || '&nbsp;'
                      }}</small>
                    </div>
                    <ColorPicker class="ml-4 mt-2 self-start" v-model="themeForm.primary_colour" />
                  </div>
                </div>

                <div class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Secondary Colour</label>
                  <div class="col-span-2 mt-2 flex items-end">
                    <div class="flex flex-col">
                      <InputMask
                        v-model="themeForm.secondary_colour"
                        :class="[vTheme.secondary_colour.$errors[0]?.$message && 'p-invalid']"
                        mask="#******"
                        slot-char=" "
                        :auto-clear="false"
                        @blur="vTheme.secondary_colour.$touch"
                      ></InputMask>
                      <small class="p-error" id="select-group-error">{{
                        vTheme.secondary_colour.$errors[0]?.$message || '&nbsp;'
                      }}</small>
                    </div>
                    <ColorPicker class="ml-4 mt-2 self-start" v-model="themeForm.secondary_colour" />
                  </div>
                </div>

                <div class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Tertiary Colour</label>
                  <div class="col-span-2 mt-2 flex items-end">
                    <div class="flex flex-col">
                      <InputMask
                        v-model="themeForm.tertiary_colour"
                        :class="[vTheme.tertiary_colour.$errors[0]?.$message && 'p-invalid']"
                        mask="#******"
                        slot-char=" "
                        :auto-clear="false"
                        @blur="vTheme.tertiary_colour.$touch"
                      ></InputMask>
                      <small class="p-error" id="select-group-error">{{
                        vTheme.tertiary_colour.$errors[0]?.$message || '&nbsp;'
                      }}</small>
                    </div>
                    <ColorPicker class="ml-4 mt-2 self-start" v-model="themeForm.tertiary_colour" />
                  </div>
                </div>

                <div class="col-span-full">
                  <div class="col-span-3 flex flex-row-reverse">
                    <div class="flex gap-x-4">
                      <Button
                        :disabled="isLoading"
                        class="!ml-auto"
                        severity="secondary"
                        outlined
                        label="Reset"
                        @click="onResetColours"
                      />
                      <Button
                        :disabled="isLoading"
                        class="!ml-auto"
                        outline
                        plain
                        label="Save Colours"
                        @click="onUpdateColours"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- GROUP LOGO SETTINGS -->
          <div class="col-span-4 grid max-w-7xl grid-cols-1 gap-x-8 gap-y-6 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
              <h2 class="text-base font-semibold leading-7 text-black">Change Logo</h2>
              <p class="mt-1 text-sm leading-6 text-gray-400">
                Update your logo to all users associated with the selected group.
              </p>
            </div>

            <div class="md:col-span-2">
              <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-3">
                <div class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Current Logo</label>
                  <div class="mt-4 flex w-52 items-end">
                    <GroupLogo
                      :logo-url="selectedGroup?.logoUrl"
                      :fallback="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'"
                    />
                  </div>
                </div>

                <div class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Upload Logo</label>
                  <div class="mt-2 flex items-end">
                    <FileUpload
                      name="logo"
                      url="./upload.php"
                      @uploader="onUploadLogo"
                      custom-upload
                      :multiple="false"
                      :file-limit="1"
                      accept="image/*"
                      :preview-width="200"
                      :max-file-size="1000000"
                      cancel-label="Reset"
                      :pt="{
                        root: {
                          class: 'w-full',
                        },
                      }"
                    >
                      <template #header="slotProps">
                        <Button
                          :disabled="isLoading"
                          class="min-w-32"
                          label="Choose"
                          @click="slotProps.chooseCallback"
                        ></Button>
                        <Button
                          :disabled="isLoading"
                          class="min-w-32"
                          label="Upload"
                          @click="slotProps.uploadCallback"
                        ></Button>
                        <Button
                          :disabled="isLoading"
                          class="!ml-0 min-w-32 sm:!ml-auto"
                          label="Reset"
                          severity="secondary"
                          outlined
                          @click="onResetLogo"
                        ></Button>
                      </template>
                      <template #empty>
                        <p>Drag and drop files to here to upload.</p>
                      </template>
                    </FileUpload>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- WIDGET SETTINGS -->
          <div class="col-span-4 grid max-w-7xl grid-cols-1 gap-x-8 gap-y-6 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
              <h2 class="text-base font-semibold leading-7 text-black">Widget Settings</h2>
              <p class="mt-1 text-sm leading-6 text-gray-400">
                Update the settings to change the behavior of your site widget.
              </p>
            </div>

            <div class="md:col-span-2">
              <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-3">
                <div class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Origination Fee</label>
                  <div class="col-span-3 mt-2 flex items-end">
                    <div class="flex flex-col">
                      <InputNumber
                        class="w-80"
                        v-model="widgetForm.origination_fee"
                        input-id="currency-us"
                        mode="currency"
                        currency="USD"
                        locale="en-US"
                        :min-fraction-digits="0"
                        :max="8000"
                        :min="0"
                        placeholder="$"
                      />
                      <small class="p-error" id="select-group-error">{{
                        vWidget.origination_fee.$errors[0]?.$message || '&nbsp;'
                      }}</small>
                    </div>
                  </div>
                </div>

                <div v-if="!Boolean(user.userSettings.lockedDiscount)" class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Customer Discount Rate</label>
                  <div class="col-span-2 mt-2 flex items-end">
                    <div class="flex flex-col">
                      <InputNumber
                        class="w-80"
                        v-model="widgetForm.customer_discount_rate"
                        input-id="percent"
                        suffix="%"
                        :min-fraction-digits="2"
                        :max="2"
                        :min="0"
                        placeholder="%"
                      />
                      <small class="p-error" id="select-group-error">{{
                        vWidget.customer_discount_rate.$errors[0]?.$message || '&nbsp;'
                      }}</small>
                    </div>
                  </div>
                </div>

                <div class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Submission Target</label>
                  <div class="mt-2 w-full">
                    <Dropdown class="w-full" v-model="widgetForm.target" :options="widgetTargets" />
                  </div>
                </div>

                <div class="col-span-full">
                  <label class="block text-sm font-medium leading-6 text-black">Widget Embed Link</label>
                  <div class="col-span-2 mt-2 flex items-end">
                    <Textarea class="w-full resize-none !font-mono" disabled :value="group.widgetScript" rows="5" />
                  </div>
                </div>

                <div class="col-span-full">
                  <div class="col-span-3 flex flex-row-reverse">
                    <div class="flex gap-x-4">
                      <Button
                        :disabled="isLoading"
                        class="!ml-auto"
                        outline
                        plain
                        label="Save Settings"
                        @click="onUpdateWidgetSettings"
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
