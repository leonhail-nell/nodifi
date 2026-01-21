import { DateFormat } from '@nodifi/ui';
import { parse } from 'date-fns';

/**
 * Constructs a `Date` from the date-part of an ISO8601 date. It does this with
 * all time values set to zero. For example, given "2020-01-01", we return a
 * date that is equivelant to "2020-01-01T00:00:00.000" in the
 * local timezone.
 */
export const fromIsoDate = (value: string | null): Date | null => {
  return value ? parse(value, DateFormat.YEAR_MONTH_DAY, new Date()) : null;
};
