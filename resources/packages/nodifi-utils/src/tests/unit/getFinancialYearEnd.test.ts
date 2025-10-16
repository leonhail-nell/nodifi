import { format } from 'date-fns';
import { describe, expect, it } from 'vitest';
import { getFinancialYearEnd } from '../../getFinancialYearEnd';

describe('get financial year end function', () => {
  it('should get financial year end for given a year', () => {
    expect(format(getFinancialYearEnd('2023'), 'dd/MM/yyyy')).toBe('30/06/2024');
    expect(format(getFinancialYearEnd('2020'), 'dd/MM/yyyy')).toBe('30/06/2021');
  });
});
