import { PageContainer, PageContent, PageLoader, RoleTreeFlow, useNode, useValidatedParams } from '@nodifi/ui';
import { Dispatch, SetStateAction, useEffect } from 'react';
import { useOutletContext } from 'react-router';
import 'reactflow/dist/style.css';

const RoleTreeIndex = () => {
  const { application, structure } = useValidatedParams(['application', 'structure']);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { data } = useNode(application, structure, { useErrorBoundary: true });

  useEffect(() => {
    setCurrentTab(structure);
  }, [setCurrentTab, structure]);

  if (!data) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageContent>
        <RoleTreeFlow allowDeleteNode data={data} />
      </PageContent>
    </PageContainer>
  );
};

export default RoleTreeIndex;
