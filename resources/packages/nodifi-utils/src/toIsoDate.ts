import { DateFormat } from '@nodifi/ui';
import { format, isValid } from 'date-fns';

/**
 * Accepts a `Date`, and returns the ISO8601 date-part e.g. "2020-01-01".
 */
export const toIsoDate = (value: Date | null): string | null => {
  return value && isValid(value) ? format(value, DateFormat.YEAR_MONTH_DAY) : null;
};
