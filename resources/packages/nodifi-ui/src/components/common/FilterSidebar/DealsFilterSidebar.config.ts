import {
  createSerializer,
  parseAsArrayOf,
  parseAsBoolean,
  parseAsIsoDate,
  parseAsNativeArrayOf,
  parseAsString,
} from 'nuqs';
import {
  type FilterOption,
  parseAsBooleanInteger,
  parseAsEnumOption,
  parseAsFilterOption,
  parseAsOptionId,
  parseAsSortField,
  parseAsSortOrder,
  parseAsSortOrderLiteral,
} from './FilterSidebar.config';

export type DealsFilterOption = FilterOption;

export const dealsQueryState = {
  filter: parseAsString,
  ownerUserFilter: parseAsArrayOf(parseAsFilterOption),
  product: parseAsArrayOf(parseAsEnumOption),
  lenders: parseAsArrayOf(parseAsFilterOption),
  statuses: parseAsArrayOf(parseAsEnumOption),
  dateFrom: parseAsIsoDate,
  dateTo: parseAsIsoDate,
  archived: parseAsBoolean,
  sort: parseAsString,
  order: parseAsSortOrderLiteral,
};

export type DealsFilterState = {
  filter: string | null;
  ownerUserFilter: DealsFilterOption[] | null;
  product: DealsFilterOption[] | null;
  lenders: DealsFilterOption[] | null;
  statuses: DealsFilterOption[] | null;
  dateFrom: Date | null;
  dateTo: Date | null;
  archived: boolean | null;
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
 * ?ownerUserFilter[]=1&ownerUserFilter[]=2&product[]=foo
 */
export const dealsFilterSerializer = createSerializer(
  {
    filter: parseAsString,
    ownerUserFilter: parseAsNativeArrayOf(parseAsOptionId),
    product: parseAsNativeArrayOf(parseAsOptionId),
    lenders: parseAsNativeArrayOf(parseAsOptionId),
    statuses: parseAsNativeArrayOf(parseAsOptionId),
    dateFrom: parseAsIsoDate,
    dateTo: parseAsIsoDate,
    archived: parseAsBooleanInteger,
    sort: parseAsSortField(sortFieldMap),
    order: parseAsSortOrder,
  },
  {
    urlKeys: {
      ownerUserFilter: 'ownerUserFilter[]',
      product: 'product[]',
      lenders: 'lenders[]',
      statuses: 'statuses[]',
    },
  }
);
