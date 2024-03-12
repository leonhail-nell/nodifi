import { Filter, Option } from '@/types';
import { EnumsAbrEntityStatus, EnumsAuState } from '@/types/enums';

export const FilterMethod = {
  state: 'State',
  postcode: 'Postcode',
} as const;

export const FilterEnumsAuStateFilter = { ...EnumsAuState, All: 'All' } as const;
export const filterEnumsAbrEntityStatusFilter = { ...EnumsAbrEntityStatus, All: 'All' } as const;

export const FilterMethodItems: Option[] = [
  { id: FilterMethod.state, value: FilterMethod.state },
  { id: FilterMethod.postcode, value: FilterMethod.postcode },
];

export const FilterStateItems: Option[] = [
  { id: FilterEnumsAuStateFilter.NSW, value: FilterEnumsAuStateFilter.NSW },
  { id: FilterEnumsAuStateFilter.VIC, value: FilterEnumsAuStateFilter.VIC },
  { id: FilterEnumsAuStateFilter.QLD, value: FilterEnumsAuStateFilter.QLD },
  { id: FilterEnumsAuStateFilter.WA, value: FilterEnumsAuStateFilter.WA },
  { id: FilterEnumsAuStateFilter.SA, value: FilterEnumsAuStateFilter.SA },
  { id: FilterEnumsAuStateFilter.TAS, value: FilterEnumsAuStateFilter.TAS },
  { id: FilterEnumsAuStateFilter.ACT, value: FilterEnumsAuStateFilter.ACT },
  { id: FilterEnumsAuStateFilter.All, value: FilterEnumsAuStateFilter.All },
];

export const FilterStatusItems: Option[] = [
  { id: filterEnumsAbrEntityStatusFilter.All, value: filterEnumsAbrEntityStatusFilter.All },
  { id: filterEnumsAbrEntityStatusFilter.Active, value: filterEnumsAbrEntityStatusFilter.Active },
];

export const DefaultFilter: Filter = {
  filterMethod: {
    active: true,
    value: FilterMethod.state,
  },
  status: {
    active: true,
    value: filterEnumsAbrEntityStatusFilter.All,
  },
  state: {
    active: true,
    value: FilterEnumsAuStateFilter.All,
  },
  postcode: {
    active: false,
    value: '',
  },
};
