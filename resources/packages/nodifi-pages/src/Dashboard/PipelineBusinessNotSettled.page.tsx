import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  dashboardSerializer,
  useDashboardFilters,
  useGetPipelineNotSettledExpanded,
  userToFilterOption,
} from '@nodifi/ui';
import { useNavigate } from 'react-router';
import PipelineExpanded from './PipelineExpanded.page';

const PipelineBusinessNotSettled = () => {
  const navigate = useNavigate();
  const { filters, setFilters, selectedBrokers, lastMonth } = useDashboardFilters();

  const { data, isLoading } = useGetPipelineNotSettledExpanded({
    lastMonth,
    brokers: selectedBrokers,
  });

  return (
    <PipelineExpanded
      title="Pipeline | Not Settled"
      shouldGroupByBroker={true}
      data={data}
      isLoading={isLoading}
      hasEstimatedSettlementDate
      lastMonth={lastMonth}
      onLastMonthChange={(checked) => setFilters({ lastMonth: checked || null })}
      selectedBrokers={selectedBrokers}
      onBrokersChange={(users) => setFilters({ brokers: users.map(userToFilterOption) })}
      onBack={() => navigate({ pathname: paths.dashboard.business.href(), search: dashboardSerializer(filters) })}
    />
  );
};

export default PipelineBusinessNotSettled;
