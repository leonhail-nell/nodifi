import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { createParser } from 'nuqs';

/**
 * Parser that stores 'asc'/'desc' in URL but serialises to 1/0 for the backend.
 * Used in filter serializers (API-facing).
 */
const viewOptionValues: ReadonlySet<string> = new Set(Object.values(CrmEnumsListViewOption));

/**
 * Parser for CRM list view options (all, recentlyViewed, allIntroducers, upcomingBirthdays).
 * Used to persist the view toggle selection in the URL query string.
 */
export const parseAsViewOption = createParser<TypeOfCrmEnumsListViewOption>({
  parse: (value: string) => {
    if (viewOptionValues.has(value)) return value as TypeOfCrmEnumsListViewOption;
    return null;
  },
  serialize: (value: TypeOfCrmEnumsListViewOption) => value,
});
