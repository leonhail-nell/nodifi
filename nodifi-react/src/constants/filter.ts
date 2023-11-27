import { Filter, Option } from '@/types';
import { EnumsAbrEntityStatus, EnumsAuState } from '@/types/enums';

export const filterMethod = {
  state: 'State',
  postcode: 'Postcode',
} as const;

export const filterEnumsAuStateFilter = { ...EnumsAuState, All: 'All' } as const;
export const filterEnumsAbrEntityStatusFilter = { ...EnumsAbrEntityStatus, All: 'All' } as const;

export const filterMethodItems: Option[] = [
  { id: filterMethod.state, value: filterMethod.state },
  { id: filterMethod.postcode, value: filterMethod.postcode },
];

export const filterStateItems: Option[] = [
  { id: filterEnumsAuStateFilter.NSW, value: filterEnumsAuStateFilter.NSW },
  { id: filterEnumsAuStateFilter.VIC, value: filterEnumsAuStateFilter.VIC },
  { id: filterEnumsAuStateFilter.QLD, value: filterEnumsAuStateFilter.QLD },
  { id: filterEnumsAuStateFilter.WA, value: filterEnumsAuStateFilter.WA },
  { id: filterEnumsAuStateFilter.SA, value: filterEnumsAuStateFilter.SA },
  { id: filterEnumsAuStateFilter.TAS, value: filterEnumsAuStateFilter.TAS },
  { id: filterEnumsAuStateFilter.ACT, value: filterEnumsAuStateFilter.ACT },
  { id: filterEnumsAuStateFilter.All, value: filterEnumsAuStateFilter.All },
];

export const filterStatusItems: Option[] = [
  { id: filterEnumsAbrEntityStatusFilter.All, value: filterEnumsAbrEntityStatusFilter.All },
  { id: filterEnumsAbrEntityStatusFilter.Active, value: filterEnumsAbrEntityStatusFilter.Active },
];

export const defaultFilter: Filter = {
  filterMethod: {
    active: true,
    value: filterMethod.state,
  },
  status: {
    active: true,
    value: filterEnumsAbrEntityStatusFilter.All,
  },
  state: {
    active: true,
    value: filterEnumsAuStateFilter.All,
  },
  postcode: {
    active: false,
    value: '',
  },
};
