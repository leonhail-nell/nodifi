import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { dashboardSerializer, useDashboardFilters, useGetPipelineNotSettledExpanded } from '@nodifi/ui';
import { useNavigate } from 'react-router';
import PipelineExpanded from './PipelineExpanded.page';

const PipelineBrokerNotSettled = () => {
  const navigate = useNavigate();
  const { filters, setFilters, selectedBrokers, lastMonth } = useDashboardFilters();

  const { data, isLoading } = useGetPipelineNotSettledExpanded({
    lastMonth,
  });

  return (
    <PipelineExpanded
      title="Pipeline | Not Settled"
      shouldGroupByBroker={false}
      data={data}
      isLoading={isLoading}
      hasEstimatedSettlementDate
      lastMonth={lastMonth}
      onLastMonthChange={(checked) => setFilters({ lastMonth: checked || null })}
      selectedBrokers={selectedBrokers}
      onBrokersChange={(users) => setFilters({ brokers: users.map((u) => ({ id: u.id, label: u.name })) })}
      onBack={() => navigate({ pathname: paths.dashboard.broker.href(), search: dashboardSerializer(filters) })}
    />
  );
};

export default PipelineBrokerNotSettled;
