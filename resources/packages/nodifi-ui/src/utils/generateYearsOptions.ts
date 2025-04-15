import { format, getYear, subYears } from 'date-fns';
import { DEFAULT_START_YEAR } from '../constants';

export const generateYearOptions = () => {
  const startYear = DEFAULT_START_YEAR;
  const currentYear = getYear(new Date());
  const endYear = currentYear + 4;
  const numberOfYears = endYear - startYear + 1;

  return Array.from({ length: numberOfYears }, (_, index) => {
    return (startYear + index).toString();
  });
};

export const calculateYearsToAdd = (toYear: string, periodLength: number, isAppending: boolean = false) => {
  const startYear = isAppending ? Number(toYear) - 1 : Number(toYear);

  return Array.from({ length: periodLength }, (_, index) => {
    return format(subYears(startYear.toString(), index), 'yyyy');
  });
};
