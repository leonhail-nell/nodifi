import {
  createSerializer,
  parseAsArrayOf,
  parseAsBoolean,
  parseAsIsoDate,
  parseAsNativeArrayOf,
  parseAsString,
} from 'nuqs';
import {
  parseAsBooleanInteger,
  parseAsEnumOption,
  parseAsFilterOption,
  parseAsOptionId,
  type FilterOption,
} from './FilterSidebar.config';

export const organisationsQueryState = {
  filter: parseAsString,
  primaryContact: parseAsArrayOf(parseAsFilterOption),
  entityType: parseAsArrayOf(parseAsEnumOption),
  role: parseAsArrayOf(parseAsEnumOption),
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
  showArchived: parseAsBoolean,
};

export type OrganisationsFilterState = {
  filter: string | null;
  primaryContact: FilterOption[] | null;
  entityType: FilterOption[] | null;
  role: FilterOption[] | null;
  createdFrom: Date | null;
  createdTo: Date | null;
  showArchived: boolean | null;
};

/**
 * Laravel compatible query string with repeated params:
 * ?primaryContact[]=1&primaryContact[]=2&entityType[]=company
 */
export const organisationsFilterSerializer = createSerializer(
  {
    filter: parseAsString,
    primaryContact: parseAsNativeArrayOf(parseAsOptionId),
    entityType: parseAsNativeArrayOf(parseAsOptionId),
    role: parseAsNativeArrayOf(parseAsOptionId),
    createdFrom: parseAsIsoDate,
    createdTo: parseAsIsoDate,
    showArchived: parseAsBooleanInteger,
  },
  {
    urlKeys: {
      primaryContact: 'primaryContact[]',
      entityType: 'entityType[]',
      role: 'role[]',
    },
  }
);
