import { buildPathWithFilterParameters } from '@nodifi/utils';
import { Order } from '../types';
import { usePaginated } from './usePaginated';

export type SortableFields = 'created_at' | 'updated_at';
export type ApplicationView = 'all' | 'recently_viewed';

export type ApplicationFilter = {
  statuses: {
    active: boolean;
    value: string[];
  };
  product: {
    active: boolean;
    value: string[];
  };
  ownerUserFilter: {
    active: boolean;
    value: string[];
  };
  lenders: {
    active: boolean;
    value: string[];
  };
  requiredLoanAmountMin: {
    active: boolean;
    value: string | null;
  };
  requiredLoanAmountMax: {
    active: boolean;
    value: string | null;
  };
  dateFrom: {
    active: boolean;
    value: string | null;
  };
  dateTo: {
    active: boolean;
    value: string | null;
  };
};

export const DefaultApplicationFilters = {
  statuses: {
    active: false,
    value: [],
  },
  product: {
    active: false,
    value: [],
  },
  ownerUserFilter: {
    active: false,
    value: [],
  },
  lenders: {
    active: false,
    value: [],
  },
  requiredLoanAmountMin: {
    active: false,
    value: null,
  },
  requiredLoanAmountMax: {
    active: false,
    value: null,
  },
  dateFrom: {
    active: false,
    value: null,
  },
  dateTo: {
    active: false,
    value: null,
  },
};

export const useApplications = (
  page: number = 1,
  rows: number = 10,
  options?: {
    filters?: ApplicationFilter;
    searchTerm?: string;
    order?: Order;
    orderKey?: SortableFields;
    view?: ApplicationView;
  }
) => {
  const { filters, searchTerm, order, orderKey, view } = options || {};

  return usePaginated<App.Data.Applications.ApplicationRowData>(
    buildPathWithFilterParameters('applications', filters, searchTerm, order, orderKey, view),
    ['applications', page, rows, filters, searchTerm, order, orderKey, view],
    page,
    rows
  );
};
