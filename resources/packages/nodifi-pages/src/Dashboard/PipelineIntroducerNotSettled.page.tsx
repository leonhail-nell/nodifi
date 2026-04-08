import { useGetPipelineNotSettledIntroducerExpanded } from '@nodifi/ui';
import { PipelineIntroducerExpanded } from './PipelineIntroducerExpanded.page';

const PipelineIntroducerNotSettled = () => (
  <PipelineIntroducerExpanded
    title="Pipeline | Not Settled"
    dateColumnHeader="Estimated Settlement Date"
    useData={useGetPipelineNotSettledIntroducerExpanded}
  />
);

export default PipelineIntroducerNotSettled;
