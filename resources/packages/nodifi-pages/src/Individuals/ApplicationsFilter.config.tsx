import { parseAsSortField, parseAsSortOrder } from '@nodifi/ui';
import { createSerializer, parseAsString } from 'nuqs';

export const applicationsQueryState = {
  filter: parseAsString,
  sort: parseAsString,
  order: parseAsSortOrder,
};

export const sortFieldMap: Record<string, string> = {
  lastUpdated: 'updated_at',
};

export const applicationsFilterSerializer = createSerializer({
  filter: parseAsString,
  sort: parseAsSortField(sortFieldMap),
  order: parseAsSortOrder,
});
