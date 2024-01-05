export const LoadingStatus = {
  Idle: 'idle',
  Loading: 'loading',
  Success: 'success',
  Error: 'error',
} as const;

export const DEFAULT_INDEX = 0;

export const DateFormat = {
  DAY_MONTH_YEAR: 'dd/MM/yyyy',
  MONTH_YEAR: 'MM/yyyy',
};

export const SortOrder = {
  asc: 'asc',
  desc: 'desc',
} as const;
export type KeyOfSortOrder = keyof typeof SortOrder;
export type TypeOfSortOrder = (typeof SortOrder)[KeyOfSortOrder];
