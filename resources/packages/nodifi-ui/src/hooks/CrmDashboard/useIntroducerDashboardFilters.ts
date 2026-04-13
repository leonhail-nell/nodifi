import { CrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { useQueryStates } from 'nuqs';
import { useMemo } from 'react';
import { introducerDashboardConfig } from './introducerDashboardConfig';

export const useIntroducerDashboardFilters = () => {
  const [filters, setFilters] = useQueryStates(introducerDashboardConfig);
  const introducerType = filters.introducerType ?? undefined;
  const lastMonth = filters.lastMonth ?? false;
  const introducerGroupIds = useMemo(() => filters.introducerGroupIds ?? [], [filters.introducerGroupIds]);
  const effectiveIntroducerType = introducerType ?? CrmDashboardEnumsIntroducerFilterType.Both;

  return { filters, setFilters, introducerType, lastMonth, introducerGroupIds, effectiveIntroducerType };
};
