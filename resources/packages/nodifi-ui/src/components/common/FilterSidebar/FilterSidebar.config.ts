import { fromIsoDate, toIsoDate } from '@nodifi/utils';
import { createParser } from 'nuqs';

export type FilterOption = { id: string; label: string };

/**
 * Parser for dynamic options (users, lenders) that preserves both id and label in URL.
 * Serializes as: id:label (e.g., "270502249084252160:John Doe")
 */
export const parseAsFilterOption = createParser({
  parse: (value: string): FilterOption => {
    const [id, ...labelParts] = value.split(':');
    return { id, label: labelParts.join(':') };
  },
  serialize: (option: FilterOption): string => `${option.id}:${option.label}`,
  eq: (a: FilterOption, b: FilterOption) => a.id === b.id,
});

/**
 * Parser for static enum options (product, status) that stores only ID in URL.
 * Labels are reconstructed using locale from enum values/translations on parse.
 * This prevents locale mismatches when URLs are shared across users.
 */
export const parseAsEnumOption = createParser({
  parse: (value: string): FilterOption => {
    // Label is reconstructed by the component using locale
    return { id: value, label: value };
  },
  serialize: (option: FilterOption): string => option.id,
  eq: (a: FilterOption, b: FilterOption) => a.id === b.id,
});

/**
 * Parser that extracts just the ID from a FilterOption
 */
export const parseAsOptionId = createParser({
  parse: (value: string): FilterOption => ({ id: value, label: '' }),
  serialize: (option: FilterOption): string => option.id,
  eq: (a: FilterOption, b: FilterOption) => a.id === b.id,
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

/**
 * Parser for sort order that narrows to 'asc' | 'desc' literal types.
 * Used in query state (URL-facing).
 */
export const parseAsSortOrderLiteral = createParser<'asc' | 'desc'>({
  parse: (value: string) => {
    if (value === 'asc' || value === 'desc') return value;
    return null;
  },
  serialize: (value: 'asc' | 'desc') => value,
});

/**
 * Custom parser that stores the TanStack column ID in the URL
 * but serialises to the backend field name for API requests.
 */
export const parseAsSortField = (sortFieldMap: Record<string, string>) =>
  createParser({
    parse: (value: string) => value,
    serialize: (value: string) => sortFieldMap[value] ?? value,
  });

export const parseAsSortOrder = createParser({
  parse: (value: string) => {
    if (value === 'asc' || value === 'desc') return value;
    return null;
  },
  serialize: (value: string) => (value === 'asc' ? '1' : '0'),
});

export const parseAsLocalDate = createParser<Date>({
  parse: (value: string) => fromIsoDate(value),
  serialize: (value: Date) => toIsoDate(value) ?? value.toISOString().slice(0, 10),
});
