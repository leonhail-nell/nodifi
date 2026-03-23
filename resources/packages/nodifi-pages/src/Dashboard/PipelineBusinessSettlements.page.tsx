import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { useGetPipelineSettlementsExpanded } from '@nodifi/ui';
import PipelineExpanded from './PipelineExpanded.page';

const PipelineBusinessSettlements = () => (
  <PipelineExpanded
    title="Pipeline | Settlements"
    shouldGroupByBroker={true}
    useData={useGetPipelineSettlementsExpanded}
    backRoute={paths.dashboard.business.href()}
  />
);

export default PipelineBusinessSettlements;
