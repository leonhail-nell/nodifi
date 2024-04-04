import { format } from 'date-fns';
import { describe, expect, it } from 'vitest';
import { getFinancialYearStart } from '../common';

describe('get financial year start function', () => {
  it('should get financial year start for given a year', () => {
    expect(format(getFinancialYearStart('2023'), 'dd/MM/yyyy')).toBe('01/07/2022');
    expect(format(getFinancialYearStart('2020'), 'dd/MM/yyyy')).toBe('01/07/2019');
  });
});
