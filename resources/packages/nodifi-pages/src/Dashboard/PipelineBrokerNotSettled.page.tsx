import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { useGetPipelineNotSettledExpanded } from '@nodifi/ui';
import PipelineExpanded from './PipelineExpanded.page';

const PipelineBrokerNotSettled = () => (
  <PipelineExpanded
    title="Pipeline | Not Settled"
    shouldGroupByBroker={false}
    useData={useGetPipelineNotSettledExpanded}
    hasEstimatedSettlementDate
    backRoute={paths.dashboard.broker.href()}
  />
);

export default PipelineBrokerNotSettled;
