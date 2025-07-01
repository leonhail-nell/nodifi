import { TypeOfEnumsApplicationsListProduct } from '@nodifi/types';
import { usePaginated } from './usePaginated';

export const useApplications = (
  page: number = 1,
  rows: number = 10,
  product?: TypeOfEnumsApplicationsListProduct[]
) => {
  let path = 'applications';

  if (product && product.length > 0) {
    const productParams = product.map((p) => `productTypes[]=${p}`).join('&');
    path += `?${productParams}`;
  }

  return usePaginated<App.Data.Applications.ApplicationRowData>(
    path,
    ['applications', product, page, rows],
    page,
    rows
  );
};
