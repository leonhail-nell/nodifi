import { format } from 'date-fns';

export type FilterObject = {
  active: boolean;
  value?: string | number | null;
};

export type FiltersType = Record<string, FilterObject>;

/**
 * @param basePath - url for the backend endpoint
 * @param filters - generic filter type for handling new filter structures
 * @param searchTerm - search term to filter the data if search bar is used
 *
 * @returns
 */

export const buildPathWithFilterParameters = (basePath: string, filters?: FiltersType, searchTerm?: string) => {
  const params = new URLSearchParams();

  if (searchTerm) {
    params.set('filter', searchTerm);
  }

  if (filters) {
    Object.entries(filters).forEach(([key, value]) => {
      const { value: setValue } = value;
      if (value.active && setValue && !setValue.toString().includes('All')) {
        key.includes('date')
          ? params.set(key, format(new Date(setValue), 'yyyy-MM-dd'))
          : params.set(key, setValue.toString());
      }
    });
  }

  if (params.size === 0) return basePath;

  return basePath + '?' + params.toString();
};
