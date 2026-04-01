import { parseAsSortField, parseAsSortOrder, parseAsSortOrderLiteral } from '@nodifi/ui';
import { createSerializer, parseAsString } from 'nuqs';

export const applicationsQueryState = {
  filter: parseAsString,
  sort: parseAsString,
  order: parseAsSortOrderLiteral,
};

export const sortFieldMap: Record<string, string> = {
  lastUpdated: 'updated_at',
  applicant: 'applicant',
  status: 'status',
  lender: 'lender',
};

export const applicationsFilterSerializer = createSerializer({
  filter: parseAsString,
  sort: parseAsSortField(sortFieldMap),
  order: parseAsSortOrder,
});
