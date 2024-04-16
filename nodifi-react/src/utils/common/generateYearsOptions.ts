import { DEFAULT_START_YEAR } from '@/constants';
import { getYear } from 'date-fns';

export const generateYearOptions = () => {
  const startYear = DEFAULT_START_YEAR;
  const currentYear = getYear(new Date());
  const endYear = currentYear + 4;
  const numberOfYears = endYear - startYear + 1;

  return Array.from({ length: numberOfYears }, (_, index) => {
    return (startYear + index).toString();
  });
};
