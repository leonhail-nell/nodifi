import { createSerializer, parseAsBoolean, parseAsIsoDate, parseAsString } from 'nuqs';
import { parseAsBooleanInteger } from './FilterSidebar.config';

export const groupsQueryState = {
  filter: parseAsString,
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
  showArchived: parseAsBoolean,
};

export type GroupsFilterState = {
  filter: string | null;
  createdFrom: Date | null;
  createdTo: Date | null;
  showArchived: boolean | null;
};

/**
 * Laravel compatible query string:
 * ?filter=term&createdFrom=2024-01-01&createdTo=2024-12-31&showArchived=1
 */
export const groupsFilterSerializer = createSerializer({
  filter: parseAsString,
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
  showArchived: parseAsBooleanInteger,
});
