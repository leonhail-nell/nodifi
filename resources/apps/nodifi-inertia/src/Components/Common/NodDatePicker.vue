<script setup lang="ts">
import { CalendarIcon } from '@heroicons/vue/24/outline';
import VueDatePicker, { type VueDatePickerProps } from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';
import { parse } from 'date-fns';
import { isNaN, isNumber } from 'lodash';
import { ref } from 'vue';

withDefaults(defineProps<VueDatePickerProps>(), {
  multiCalendars: undefined,
  modelValue: undefined,
  modelType: undefined,
  position: 'center',
  dark: false,
  format: 'dd/MM/yyyy',
  closeOnScroll: false,
  autoPosition: true,
  closeOnAutoApply: true,
  altPosition: undefined,
  transitions: true,
  formatLocale: undefined,
  utc: false,
  ariaLabels: () => ({}),
  offset: 10,
  hideNavigation: () => [],
  timezone: undefined,
  vertical: false,
  disableMonthYearSelect: false,
  disableYearSelect: false,
  menuClassName: undefined,
  dayClass: undefined,
  yearRange: () => [1900, 2100],
  multiCalendarsSolo: false,
  calendarCellClassName: undefined,
  enableTimePicker: true,
  autoApply: false,
  disabledDates: () => [],
  monthNameFormat: 'short',
  startDate: undefined,
  startTime: undefined,
  hideOffsetDates: false,
  autoRange: undefined,
  noToday: false,
  disabledWeekDays: () => [],
  allowedDates: undefined,
  showNowButton: false,
  nowButtonLabel: 'Now',
  markers: () => [],
  modeHeight: 255,
  escClose: true,
  spaceConfirm: true,
  monthChangeOnArrows: true,
  presetRanges: () => [],
  flow: () => [],
  partialFlow: false,
  preventMinMaxNavigation: false,
  minRange: undefined,
  maxRange: undefined,
  multiDatesLimit: undefined,
  reverseYears: false,
  keepActionRow: false,
  weekPicker: false,
  filters: () => ({}),
  arrowNavigation: false,
  multiStatic: true,
  disableTimeRangeValidation: false,
  highlight: undefined,
  highlightWeekDays: undefined,
  highlightDisabledDays: false,
  teleport: undefined,
  teleportCenter: false,
  locale: 'en-Us',
  weekNumName: 'W',
  weekStart: 1,
  weekNumbers: undefined,
  calendarClassName: undefined,
  noSwipe: false,
  monthChangeOnScroll: true,
  dayNames: undefined,
  monthPicker: false,
  customProps: null,
  yearPicker: false,
  modelAuto: false,
  selectText: 'Select',
  cancelText: 'Cancel',
  previewFormat: () => '',
  multiDates: false,
  partialRange: true,
  ignoreTimeValidation: false,
  minDate: undefined,
  maxDate: undefined,
  minTime: undefined,
  maxTime: undefined,
  name: undefined,
  placeholder: '',
  hideInputIcon: false,
  clearable: true,
  state: undefined,
  required: false,
  autocomplete: 'off',
  inputClassName: undefined,
  inlineWithInput: false,
  textInputOptions: () => ({
    openMenu: false,
    format: (value: string) => {
      const formattedDate = parse(value.replaceAll(/[./]/g, '-'), 'dd/MM/yyyy', new Date());
      if (!isNumber(formattedDate.valueOf()) || isNaN(formattedDate.valueOf())) {
        return new Date();
      }
      return formattedDate;
    },
  }),
  fixedStart: false,
  fixedEnd: false,
  timePicker: false,
  enableSeconds: false,
  is24: true,
  noHoursOverlay: false,
  noMinutesOverlay: false,
  noSecondsOverlay: false,
  hoursGridIncrement: 1,
  minutesGridIncrement: 5,
  secondsGridIncrement: 5,
  hoursIncrement: 1,
  minutesIncrement: 1,
  secondsIncrement: 1,
  range: false,
  uid: undefined,
  disabled: false,
  readonly: false,
  inline: false,
  textInput: () => ({
    openMenu: false,
    format: (value: string) => {
      const formattedDate = parse(value.replaceAll(/[/|-]/g, ''), 'ddMMyyyy', new Date());
      if (!isNumber(formattedDate.valueOf()) || isNaN(formattedDate.valueOf())) {
        return new Date();
      }
      return formattedDate;
    },
  }),
  onClickOutside: undefined,
  noDisabledRange: false,
  sixWeeks: false,
  actionRow: () => ({}),
  allowPreventDefault: false,
  closeOnClearValue: true,
  focusStartDate: false,
  disabledTimes: undefined,
  showLastInRange: true,
  timePickerInline: false,
  calendar: undefined,
  autoApplyMonth: true,
});

defineEmits([
  'update:model-value',
  'text-submit',
  'closed',
  'cleared',
  'open',
  'focus',
  'blur',
  'internal-model-change',
  'recalculate-position',
  'flow-step',
  'update-month-year',
  'invalid-select',
  'invalid-fixed-range',
  'tooltip-open',
  'tooltip-close',
  'time-picker-open',
  'time-picker-close',
  'am-pm-change',
  'range-start',
  'range-end',
  'click-icon',
]);

const calendarRef = ref();

function handleClickIcon() {
  calendarRef.value.openMenu();
}
</script>

<template>
  <VueDatePicker
    ref="calendarRef"
    v-bind="$props"
    id="nodifi-datepicker"
    @update:model-value="$emit('update:model-value', $event)"
    @text-submit="$emit('text-submit', $event)"
    @closed="$emit('closed', $event)"
    @cleared="$emit('cleared', $event)"
    @open="$emit('open', $event)"
    @focus="$emit('focus', $event)"
    @blur="$emit('blur', $event)"
    @internal-model-change="$emit('internal-model-change', $event)"
    @recalculate-position="$emit('recalculate-position', $event)"
    @flow-step="$emit('flow-step', $event)"
    @update-month-year="$emit('update-month-year', $event)"
    @invalid-select="$emit('invalid-select', $event)"
    @invalid-fixed-range="$emit('invalid-fixed-range', $event)"
    @tooltip-open="$emit('tooltip-open', $event)"
    @tooltip-close="$emit('tooltip-close', $event)"
    @time-picker-open="$emit('time-picker-open', $event)"
    @time-picker-close="$emit('time-picker-close', $event)"
    @am-pm-change="$emit('am-pm-change', $event)"
    @range-start="$emit('range-start', $event)"
    @range-end="$emit('range-end', $event)"
  >
    <template #input-icon>
      <CalendarIcon class="nd-h-5 nd-w-5 nd-ml-4" @click="handleClickIcon" />
    </template>
  </VueDatePicker>
</template>

<style scoped>
#nodifi-datepicker {
  --dp-background-color: #ffffff;
  --dp-text-color: #212121;
  --dp-hover-color: #f3f3f3;
  --dp-hover-text-color: #212121;
  --dp-hover-icon-color: #959595;
  --dp-primary-color: var(--primary-color-500);
  --dp-primary-text-color: #f8f5f5;
  --dp-secondary-color: var(--secondary-color-500);
  --dp-border-color: #ddd;
  --dp-menu-border-color: #ddd;
  --dp-border-color-hover: var(--primary-color-500);
  --dp-disabled-color: #f6f6f6;
  --dp-scroll-bar-background: #f3f3f3;
  --dp-scroll-bar-color: #959595;
  --dp-success-color: #76d275;
  --dp-success-color-disabled: #a3d9b1;
  --dp-icon-color: #959595;
  --dp-danger-color: #ff6f60;
  --dp-highlight-color: rgba(25, 118, 210, 0.1);

  /*General*/
  --dp-font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica, Arial, sans-serif,
    Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol;
  --dp-border-radius: 6px;
  /*Configurable border-radius*/
  --dp-cell-border-radius: 4px;
  /*Specific border radius for the calendar cell*/
  --dp-common-transition: all 0.1s ease-in;
  /*Generic transition applied on buttons and calendar cells*/

  /*Sizing*/
  --dp-button-height: 35px;
  /*Size for buttons in overlays*/
  --dp-month-year-row-height: 35px;
  /*Height of the month-year select row*/
  --dp-month-year-row-button-size: 35px;
  /*Specific height for the next/previous buttons*/
  --dp-button-icon-height: 20px;
  /*Icon sizing in buttons*/
  --dp-cell-size: 35px;
  /*Width and height of calendar cell*/
  --dp-cell-padding: 5px;
  /*Padding in the cell*/
  --dp-common-padding: 10px;
  /*Common padding used*/
  --dp-input-icon-padding: 35px;
  /*Padding on the left side of the input if icon is present*/
  --dp-input-padding: 0.75rem;
  /*Padding in the input*/
  --dp-menu-min-width: 260px;
  /*Adjust the min width of the menu*/
  --dp-action-buttons-padding: 2px 5px;
  /*Adjust padding for the action buttons in action row*/
  --dp-row-maring: 5px 0;
  /*Adjust the spacing between rows in the calendar*/
  --dp-calendar-header-cell-padding: 0.5rem;
  /*Adjust padding in calendar header cells*/
  --dp-two-calendars-spacing: 10px;
  /*Space between multiple calendars*/
  --dp-overlay-col-padding: 3px;
  /*Padding in the overlay column*/
  --dp-time-inc-dec-button-size: 32px;
  /*Sizing for arrow buttons in the time picker*/
  --dp-menu-padding: 6px 8px;
  /*Menu padding*/

  /*Font sizes*/
  --dp-font-size: 1rem;
  /*Default font-size*/
  --dp-preview-font-size: 0.8rem;
  /*Font size of the date preview in the action row*/
  --dp-time-font-size: 0.8rem;
  /*Font size in the time picker*/

  /*Transitions*/
  --dp-animation-duration: 0.1s;
  /*Transition duration*/
  --dp-menu-appear-transition-timing: cubic-bezier(0.4, 0, 1, 1);
  /*Timing on menu appear animation*/
  --dp-transition-timing: ease-out;
  /*Timing on slide animations*/
}
</style>
