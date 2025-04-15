import { addQuarters, endOfQuarter, format, getQuarter, startOfQuarter, subQuarters } from 'date-fns';
import { BASCalculatorQuarterOption } from '../types';
/**
 * @param date Start date of quarters.
 * @param count Number of quarters to add, positive adds quarters next to start date, negative adds previous quarters.
 * @returns Array of quarters with custom start and end dates to match LMG quarters.
 */
export const generateQuarters = (date: Date, count: number): BASCalculatorQuarterOption[] => {
  if (!date && !count) return [];

  const subtract = count < 0;

  return Array.from({ length: Math.abs(count) }, (_, index): BASCalculatorQuarterOption => {
    const currentQuarter = startOfQuarter(date);
    const subQuarter = subtract ? subQuarters(currentQuarter, index) : addQuarters(currentQuarter, index);
    const adjustQuarter = addQuarters(subQuarter, 2);

    return {
      quarter: getQuarter(adjustQuarter),
      startDate: format(subQuarter, 'yyyy-MM-dd'),
      endDate: format(endOfQuarter(subQuarter), 'yyyy-MM-dd'),
      totalSalesExGst: '',
      gstOnSales: '',
      totalPurchasesExGst: '',
      gstOnPurchases: '',
      adjustments: '',
      salariesAndWages: '',
    };
  });
};
