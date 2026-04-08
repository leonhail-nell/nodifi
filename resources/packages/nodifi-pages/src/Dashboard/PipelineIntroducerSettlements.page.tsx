import { useGetPipelineSettlementIntroducerExpanded } from '@nodifi/ui';
import { PipelineIntroducerExpanded } from './PipelineIntroducerExpanded.page';

const PipelineIntroducerSettlements = () => (
  <PipelineIntroducerExpanded title="Pipeline | Settlements" useData={useGetPipelineSettlementIntroducerExpanded} />
);

export default PipelineIntroducerSettlements;
