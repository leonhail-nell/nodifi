import { useMemo } from 'react';
import { useSearchParams } from 'react-router';
import { FilterSidebarConfig } from '../types';
import { useDebounce } from './useDebounce';

export interface UseFilterParamsResult {
  /**
   * Debounced filters ready for API calls
   */
  filters: Record<string, string | string[] | boolean | null>;
  /**
   * Raw filters (not debounced) for immediate UI updates
   */
  rawFilters: Record<string, string | string[] | boolean | null>;
  /**
   * Whether any filters are currently applied
   */
  hasFilters: boolean;
}

/**
 * Extract and debounce filter parameters from URL based on FilterSidebar configuration.
 *
 * @param config - FilterSidebar configuration defining filter fields
 * @param debounceMs - Debounce delay in milliseconds (default: 400ms)
 * @returns Object containing debounced filters, raw filters, and hasFilters flag
 *
 * @example
 * ```typescript
 * const { filters } = useFilterParams(DEALS_FILTER_CONFIG);
 * const { data } = useApplications({ ...filters, page, searchTerm });
 * ```
 */
export const useFilterParams = (config: FilterSidebarConfig, debounceMs = 400): UseFilterParamsResult => {
  const [searchParams] = useSearchParams();

  const rawFilters = useMemo(() => {
    const filters: Record<string, string | string[] | boolean | null> = {};

    config.fields.forEach((field) => {
      if (field.type === 'autocomplete' && field.multiple) {
        // Multi-select autocomplete: get all values
        const values = searchParams.getAll(field.id);
        if (values.length > 0) {
          filters[field.id] = values;
        }
      } else if (field.type === 'dateRange') {
        // Date range: extract both from and to
        const from = searchParams.get(field.fromId);
        const to = searchParams.get(field.toId);
        if (from) filters[field.fromId] = from;
        if (to) filters[field.toId] = to;
      } else if (field.type === 'checkbox') {
        // Checkbox: convert to boolean
        const value = searchParams.get(field.id);
        if (value === 'true') {
          filters[field.id] = true;
        }
      } else {
        // Single-select autocomplete or other single-value fields
        const value = searchParams.get(field.id);
        if (value) {
          filters[field.id] = value;
        }
      }
    });

    return filters;
  }, [searchParams, config]);

  const debouncedFilters = useDebounce(rawFilters, debounceMs);

  return {
    filters: debouncedFilters,
    rawFilters,
    hasFilters: Object.keys(rawFilters).length > 0,
  };
};
