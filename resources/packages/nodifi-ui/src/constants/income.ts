import { NodifiEnumValuesEmploymentJobStatus } from '@/types/enums';
import { t } from 'i18next';

export const EmploymentJobStatusOptions = [
  {
    value: NodifiEnumValuesEmploymentJobStatus.FullTime,
    label: t(NodifiEnumValuesEmploymentJobStatus.FullTime, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.PartTime,
    label: t(NodifiEnumValuesEmploymentJobStatus.PartTime, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.Casual,
    label: t(NodifiEnumValuesEmploymentJobStatus.Casual, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.Contract,
    label: t(NodifiEnumValuesEmploymentJobStatus.Contract, { ns: 'kinds' }),
  },
];

export const SelfEmployedEmploymentJobStatusOptions = [
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader,
    label: t(NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany,
    label: t(NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther,
    label: t(NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther, { ns: 'kinds' }),
  },
];
