import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { dashboardSerializer, useDashboardFilters, useGetPipelineSettlementsExpanded } from '@nodifi/ui';
import { useNavigate } from 'react-router';
import PipelineExpanded from './PipelineExpanded.page';

const PipelineBrokerSettlements = () => {
  const navigate = useNavigate();
  const { filters, setFilters, selectedBrokers, lastMonth } = useDashboardFilters();

  const { data, isLoading } = useGetPipelineSettlementsExpanded({
    lastMonth,
  });

  return (
    <PipelineExpanded
      title="Pipeline | Settlements"
      shouldGroupByBroker={false}
      data={data}
      isLoading={isLoading}
      lastMonth={lastMonth}
      onLastMonthChange={(checked) => setFilters({ lastMonth: checked || null })}
      selectedBrokers={selectedBrokers}
      onBrokersChange={(users) => setFilters({ brokers: users.map((u) => ({ id: u.id, label: u.name })) })}
      onBack={() => navigate({ pathname: paths.dashboard.broker.href(), search: dashboardSerializer(filters) })}
    />
  );
};

export default PipelineBrokerSettlements;
