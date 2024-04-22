import { add, eachQuarterOfInterval, endOfQuarter, format, startOfQuarter } from 'date-fns';

export const defaultFiscalQuarter = {
  startDate: '',
  quarter: 1,
  endDate: format(new Date(), 'yyyy-MM-dd'),
  totalSalesExGst: '',
  gstOnSales: '',
  totalPurchasesExGst: '',
  gstOnPurchases: '',
  adjustments: '',
  salariesAndWages: '',
};

export const fiscalStart = new Date(new Date().getFullYear(), 6, 1);

export const quarterOptions = eachQuarterOfInterval({
  start: fiscalStart,
  end: add(fiscalStart, { years: 1, days: -1 }),
}).map((quarterDate) => ({
  startDate: format(startOfQuarter(quarterDate), 'yyyy-MM-dd'),
  endDate: format(endOfQuarter(quarterDate), 'yyyy-MM-dd'),
  label: `${format(startOfQuarter(quarterDate), 'MMM')} - ${format(endOfQuarter(quarterDate), 'MMM')}`,
}));
