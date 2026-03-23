import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { useGetPipelineSettlementsExpanded } from '@nodifi/ui';
import PipelineExpanded from './PipelineExpanded.page';

const PipelineBrokerSettlements = () => (
  <PipelineExpanded
    title="Pipeline | Settlements"
    shouldGroupByBroker={false}
    useData={useGetPipelineSettlementsExpanded}
    backRoute={paths.dashboard.broker.href()}
  />
);

export default PipelineBrokerSettlements;
