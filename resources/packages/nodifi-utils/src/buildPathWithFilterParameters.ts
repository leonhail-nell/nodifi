type FilterObject = {
  active: boolean;
  value?: string[] | string | null;
};

export type FiltersType = Record<string, FilterObject>;

/**
 * @param basePath - url for the backend endpoint
 * @param filters - generic filter type for handling new filter structures
 * @param searchTerm - search term to filter the data if search bar is used
 *
 * @returns
 */

export const buildPathWithFilterParameters = <T extends FiltersType, H>(
  basePath: string,
  filters?: T,
  searchTerm?: string,
  order?: H,
  orderKey?: string,
  view?: 'all' | 'recently_viewed'
) => {
  const params = new URLSearchParams();

  if (searchTerm) {
    params.set('filter', searchTerm);
  }

  if (filters) {
    Object.entries(filters).forEach(([key, value]) => {
      const { value: setValue } = value;
      if (value.active && setValue && !setValue.includes('all')) {
        if (Array.isArray(setValue)) {
          setValue.forEach((val) => {
            if (!val.includes('all')) {
              params.append(`${key}[]`, val);
            }
          });
          return;
        }

        params.set(key, setValue);
      }
    });
  }

  if (order && orderKey) {
    params.set('order', order === 'asc' ? '0' : '1');
    params.set('sort', orderKey);
  }

  if (view) {
    params.set('view', view);
  }

  if (params.size === 0) return basePath;

  return basePath + '?' + params.toString();
};
