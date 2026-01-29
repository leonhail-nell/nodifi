import { createSerializer, parseAsBoolean, parseAsIsoDate, parseAsString } from 'nuqs';
import { type FilterOption, parseAsBooleanInteger } from './FilterSidebar.config';

export type IndividualsFilterOption = FilterOption;

export const individualsQueryState = {
  filter: parseAsString,
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
  showArchived: parseAsBoolean,
  // Note: roles filter excluded as backend doesn't support it yet
  // roles: parseAsArrayOf(parseAsEnumOption),
};

export type IndividualsFilterState = {
  filter: string | null;
  createdFrom: Date | null;
  createdTo: Date | null;
  showArchived: boolean | null;
  // Note: roles filter excluded as backend doesn't support it yet
  // roles: IndividualsFilterOption[] | null;
};

/**
 * Laravel compatible query string with repeated params.
 * Maps to GetIndividualsRequest parameters: filter, createdFrom, createdTo, showArchived
 */
export const individualsFilterSerializer = createSerializer({
  filter: parseAsString,
  createdFrom: parseAsIsoDate,
  createdTo: parseAsIsoDate,
  showArchived: parseAsBooleanInteger,
  // Note: roles filter excluded as backend doesn't support it yet
  // roles: parseAsNativeArrayOf(parseAsOptionId),
});
