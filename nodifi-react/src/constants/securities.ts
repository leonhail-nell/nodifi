import { NodifiEnumValuesCondition } from '@/types/enums';

export const conditionOptions = [
  {
    label: 'New',
    value: NodifiEnumValuesCondition.New,
  },
  {
    label: 'Used',
    value: NodifiEnumValuesCondition.Used,
  },
] as const;
