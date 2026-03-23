import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { useGetPipelineNotSettledExpanded } from '@nodifi/ui';
import PipelineExpanded from './PipelineExpanded.page';

const PipelineBusinessNotSettled = () => (
  <PipelineExpanded
    title="Pipeline | Not Settled"
    shouldGroupByBroker={true}
    useData={useGetPipelineNotSettledExpanded}
    hasEstimatedSettlementDate
    backRoute={paths.dashboard.business.href()}
  />
);

export default PipelineBusinessNotSettled;
