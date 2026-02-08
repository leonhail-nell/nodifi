import { createParser, createSerializer, parseAsBoolean, parseAsIsoDate, parseAsString } from 'nuqs';
import { type FilterOption, parseAsBooleanInteger } from './FilterSidebar.config';

export type IndividualsFilterOption = FilterOption;

/**
 * Parser for sort order that narrows to 'asc' | 'desc' literal types.
 */
const parseAsSortOrderLiteral = createParser<'asc' | 'desc'>({
  parse: (value: string) => {
    if (value === 'asc' || value === 'desc') return value;
    return null;
  },
  serialize: (value: 'asc' | 'desc') => value,
});

export const individualsQueryState = {
  filter: parseAsString,
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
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
 * Custom parser that stores the TanStack column ID in the URL
 * but serialises to the backend field name for API requests.
 */
const parseAsSortField = createParser({
  parse: (value: string) => value,
  serialize: (value: string) => sortFieldMap[value] ?? value,
});

/**
 * Custom parser that stores 'asc'/'desc' in the URL
 * but serialises to 1/0 for the backend.
 */
const parseAsSortOrder = createParser({
  parse: (value: string) => {
    if (value === 'asc' || value === 'desc') return value;
    return null;
  },
  serialize: (value: string) => (value === 'asc' ? '1' : '0'),
});

/**
 * Laravel compatible query string with repeated params.
 * Maps to GetIndividualsRequest parameters: filter, createdFrom, createdTo, showArchived, sort, order
 */
export const individualsFilterSerializer = createSerializer({
  filter: parseAsString,
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
  showArchived: parseAsBooleanInteger,
  sort: parseAsSortField,
  order: parseAsSortOrder,
  // Note: roles filter excluded as backend doesn't support it yet
  // roles: parseAsNativeArrayOf(parseAsOptionId),
});
