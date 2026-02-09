import { createSerializer, parseAsBoolean, parseAsIsoDate, parseAsString } from 'nuqs';
import {
  parseAsBooleanInteger,
  parseAsSortField,
  parseAsSortOrder,
  parseAsSortOrderLiteral,
} from './FilterSidebar.config';

export const groupsQueryState = {
  filter: parseAsString,
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
  showArchived: parseAsBoolean,
  sort: parseAsString,
  order: parseAsSortOrderLiteral,
};

export type GroupsFilterState = {
  filter: string | null;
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
 * Laravel compatible query string:
 * ?filter=term&createdFrom=2024-01-01&createdTo=2024-12-31&showArchived=1&sort=name&order=1
 */
export const groupsFilterSerializer = createSerializer({
  filter: parseAsString,
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
  showArchived: parseAsBooleanInteger,
  sort: parseAsSortField(sortFieldMap),
  order: parseAsSortOrder,
});
