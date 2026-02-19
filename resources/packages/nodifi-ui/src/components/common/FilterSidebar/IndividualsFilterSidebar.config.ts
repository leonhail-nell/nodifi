import { createSerializer, parseAsBoolean, parseAsString } from 'nuqs';
import {
  type FilterOption,
  parseAsBooleanInteger,
  parseAsLocalDate,
  parseAsSortField,
  parseAsSortOrder,
  parseAsSortOrderLiteral,
} from './FilterSidebar.config';

export type IndividualsFilterOption = FilterOption;

export const individualsQueryState = {
  filter: parseAsString,
  createdFrom: parseAsLocalDate,
  createdTo: parseAsLocalDate,
  showArchived: parseAsBoolean,
  sort: parseAsString,
  order: parseAsSortOrderLiteral,
  // Note: roles filter excluded as backend doesn't support it yet
  // roles: parseAsArrayOf(parseAsEnumOption),
};

export type IndividualsFilterState = {
  filter: string | null;
  createdFrom: Date | null;
  createdTo: Date | null;
  showArchived: boolean | null;
  sort: string | null;
  order: 'asc' | 'desc' | null;
  // Note: roles filter excluded as backend doesn't support it yet
  // roles: IndividualsFilterOption[] | null;
};

/**
 * Maps TanStack Table column IDs (camelCase) to backend sort field names (snake_case).
 */
const sortFieldMap: Record<string, string> = {
  name: 'name',
  phone: 'phone',
  email: 'email',
  createdAt: 'created_at',
  updatedAt: 'updated_at',
};

/**
 * Laravel compatible query string with repeated params.
 * Maps to GetIndividualsRequest parameters: filter, createdFrom, createdTo, showArchived, sort, order
 */
export const individualsFilterSerializer = createSerializer({
  filter: parseAsString,
  createdFrom: parseAsLocalDate,
  createdTo: parseAsLocalDate,
  showArchived: parseAsBooleanInteger,
  sort: parseAsSortField(sortFieldMap),
  order: parseAsSortOrder,
  // Note: roles filter excluded as backend doesn't support it yet
  // roles: parseAsNativeArrayOf(parseAsOptionId),
});
