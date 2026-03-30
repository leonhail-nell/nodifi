import currency from 'currency.js';

export const formatCurrencyCompact = (val: number): string => {
  if (Math.abs(val) >= 1_000_000) {
    return currency(val / 1_000_000, { pattern: '!#M', negativePattern: '-!#M', precision: 1 }).format();
  }

  if (Math.abs(val) >= 1_000) {
    const precision = Number.isInteger(val / 1_000) ? 0 : 1;
    return currency(val / 1_000, { pattern: '!#k', negativePattern: '-!#k', precision }).format();
  }

  return currency(val, { pattern: '!#', precision: 0 }).format();
};
