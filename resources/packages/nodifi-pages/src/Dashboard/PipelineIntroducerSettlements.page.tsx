import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import {
  introducerDashboardSerializer,
  useGetPipelineSettlementIntroducerExpanded,
  useIntroducerDashboardFilters,
} from '@nodifi/ui';
import { useNavigate } from 'react-router';
import { PipelineIntroducerExpanded } from './PipelineIntroducerExpanded.page';

const PipelineIntroducerSettlements = () => {
  const navigate = useNavigate();
  const { filters, setFilters, introducerType, lastMonth, introducerGroupIds, effectiveIntroducerType } =
    useIntroducerDashboardFilters();

  const { data, isLoading, isSuccess } = useGetPipelineSettlementIntroducerExpanded({
    lastMonth,
    introducerType: effectiveIntroducerType,
    introducerGroupIds: introducerGroupIds.length ? introducerGroupIds : undefined,
  });

  return (
    <PipelineIntroducerExpanded
      title="Pipeline | Settlements"
      data={data}
      isLoading={isLoading}
      isSuccess={isSuccess}
      lastMonth={lastMonth}
      onLastMonthChange={(checked) => setFilters({ lastMonth: checked || null })}
      introducerType={introducerType}
      onIntroducerTypeChange={(type) => setFilters({ introducerType: type, introducerGroupIds: null })}
      introducerGroupIds={introducerGroupIds}
      onIntroducerGroupIdsChange={(ids) => setFilters({ introducerGroupIds: ids.length ? ids : null })}
      onBack={() =>
        navigate({ pathname: paths.dashboard.introducer.href(), search: introducerDashboardSerializer(filters) })
      }
    />
  );
};

export default PipelineIntroducerSettlements;
