import {
  createParser,
  createSerializer,
  parseAsArrayOf,
  parseAsBoolean,
  parseAsIsoDate,
  parseAsNativeArrayOf,
  parseAsString,
} from 'nuqs';

export type DealsFilterOption = { id: string; label: string };

/**
 * Parser for dynamic options (users, lenders) that preserves both id and label in URL.
 * Serializes as: id:label (e.g., "270502249084252160:John Doe")
 */
export const parseAsFilterOption = createParser({
  parse: (value: string): DealsFilterOption => {
    const [id, ...labelParts] = value.split(':');
    return { id, label: labelParts.join(':') };
  },
  serialize: (option: DealsFilterOption): string => `${option.id}:${option.label}`,
  eq: (a: DealsFilterOption, b: DealsFilterOption) => a.id === b.id,
});

/**
 * Parser for static enum options (product, status) that stores only ID in URL.
 * Labels are reconstructed using locale from enum values/translations on parse.
 * This prevents locale mismatches when URLs are shared across users.
 */
export const parseAsEnumOption = createParser({
  parse: (value: string): DealsFilterOption => {
    // Label is reconstructed by the component using locale
    return { id: value, label: value };
  },
  serialize: (option: DealsFilterOption): string => option.id,
  eq: (a: DealsFilterOption, b: DealsFilterOption) => a.id === b.id,
});

/**
 * Parser that extracts just the ID from a DealsFilterOption
 */
const parseAsOptionId = createParser({
  parse: (value: string): DealsFilterOption => ({ id: value, label: '' }),
  serialize: (option: DealsFilterOption): string => option.id,
  eq: (a: DealsFilterOption, b: DealsFilterOption) => a.id === b.id,
});

/**
 * Parser for boolean values that serializes as integers (0 or 1) in URLs.
 */
export const parseAsBooleanInteger = createParser({
  parse: (value: string): boolean => {
    return value === '1';
  },
  serialize: (value: boolean): string => {
    return value ? '1' : '0';
  },
});

export const dealsQueryState = {
  filter: parseAsString,
  ownerUserFilter: parseAsArrayOf(parseAsFilterOption),
  product: parseAsArrayOf(parseAsEnumOption),
  lenders: parseAsArrayOf(parseAsFilterOption),
  statuses: parseAsArrayOf(parseAsEnumOption),
  dateFrom: parseAsIsoDate,
  dateTo: parseAsIsoDate,
  archived: parseAsBoolean,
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
