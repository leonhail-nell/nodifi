import { TypeOfEnumsApplicationsListProduct } from '@nodifi/types';
import { buildPathWithFilterParameters } from '../utils';
import { FilterObject } from '../utils/buildPathWithFilterParameters';
import { usePaginated } from './usePaginated';

export type ApplicationFilter = {
  statuses?: FilterObject;
};

export const useApplications = (
  page: number = 1,
  rows: number = 10,
  options?: {
    filters?: ApplicationFilter;
    searchTerm?: string;
    products?: TypeOfEnumsApplicationsListProduct[];
  }
) => {
  let path = 'applications';

  const { filters, searchTerm, products } = options || {};

  if (products && products.length > 0) {
    const productParams = products.map((p) => `productTypes[]=${p}`).join('&');
    path += `?${productParams}`;
  }

  return usePaginated<App.Data.Applications.ApplicationRowData>(
    buildPathWithFilterParameters(path, filters, searchTerm),
    ['applications', page, rows, filters, searchTerm, products],
    page,
    rows
  );
};
