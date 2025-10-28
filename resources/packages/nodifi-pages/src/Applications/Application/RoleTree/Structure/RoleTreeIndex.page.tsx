import { PageContainer, PageContent, PageLoader, RoleTreeFlow, useNode } from '@nodifi/ui';
import { Dispatch, SetStateAction, useEffect } from 'react';
import { useOutletContext, useParams } from 'react-router-dom';
import 'reactflow/dist/style.css';
const RoleTreeIndex = () => {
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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageContent>
        <RoleTreeFlow allowDeleteNode={false} data={data} />
      </PageContent>
    </PageContainer>
  );
};

export default RoleTreeIndex;
