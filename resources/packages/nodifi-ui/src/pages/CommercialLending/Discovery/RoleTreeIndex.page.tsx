import { Dispatch, SetStateAction, useEffect } from 'react';
import { useOutletContext, useParams } from 'react-router-dom';
import 'reactflow/dist/style.css';
import { PageContainer, PageContent, PageLoader, RoleTreeFlow } from '../../../components';
import { useNode } from '../../../hooks';

type RoleTreeProps = {
  allowDeleteNode?: boolean;
};

export const RoleTreeIndex = ({ allowDeleteNode = true }: RoleTreeProps) => {
  const { application, structure } = useParams();

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { data } = useNode(application, structure, { useErrorBoundary: true });

  useEffect(() => {
    setCurrentTab(structure || '');
  }, [setCurrentTab, structure]);

  if (!data) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer>
      <PageContent>
        <RoleTreeFlow allowDeleteNode={allowDeleteNode} data={data} />
      </PageContent>
    </PageContainer>
  );
};
export default RoleTreeIndex;
