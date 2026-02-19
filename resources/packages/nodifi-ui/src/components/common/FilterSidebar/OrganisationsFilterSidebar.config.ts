import { createSerializer, parseAsArrayOf, parseAsBoolean, parseAsNativeArrayOf, parseAsString } from 'nuqs';
import {
  parseAsBooleanInteger,
  parseAsEnumOption,
  parseAsFilterOption,
  parseAsLocalDate,
  parseAsOptionId,
  parseAsSortField,
  parseAsSortOrder,
  parseAsSortOrderLiteral,
  type FilterOption,
} from './FilterSidebar.config';

export const organisationsQueryState = {
  filter: parseAsString,
  primaryContact: parseAsArrayOf(parseAsFilterOption),
  entityType: parseAsArrayOf(parseAsEnumOption),
  role: parseAsArrayOf(parseAsEnumOption),
  createdFrom: parseAsLocalDate,
  createdTo: parseAsLocalDate,
  showArchived: parseAsBoolean,
  sort: parseAsString,
  order: parseAsSortOrderLiteral,
};

export type OrganisationsFilterState = {
  filter: string | null;
  primaryContact: FilterOption[] | null;
  entityType: FilterOption[] | null;
  role: FilterOption[] | null;
  createdFrom: Date | null;
  createdTo: Date | null;
  showArchived: boolean | null;
  sort: string | null;
  order: 'asc' | 'desc' | null;
};

/**
 * Maps TanStack Table column IDs (camelCase) to backend sort field names (snake_case).
 */
const sortFieldMap: Record<string, string> = {
  name: 'name',
  createdAt: 'created_at',
  updatedAt: 'updated_at',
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
    createdFrom: parseAsLocalDate,
    createdTo: parseAsLocalDate,
    showArchived: parseAsBooleanInteger,
    sort: parseAsSortField(sortFieldMap),
    order: parseAsSortOrder,
  },
  {
    urlKeys: {
      primaryContact: 'primaryContact[]',
      entityType: 'entityType[]',
      role: 'role[]',
    },
  }
);
