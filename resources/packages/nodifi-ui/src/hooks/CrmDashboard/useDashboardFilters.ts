import { useQueryStates } from 'nuqs';
import { dashboardConfig, filterOptionToUser } from './dashboardConfig';

export const useDashboardFilters = () => {
  const [filters, setFilters] = useQueryStates(dashboardConfig);
  const selectedBrokers = (filters.brokers ?? []).map(filterOptionToUser);
  const lastMonth = filters.lastMonth ?? false;

  return { filters, setFilters, selectedBrokers, lastMonth };
};
