import { Dispatch, SetStateAction, useEffect, useMemo } from 'react';
import { useOutletContext, useParams } from 'react-router-dom';
import { ReactFlowProvider } from 'reactflow';
import 'reactflow/dist/style.css';
import { PageLoader, RoleTree } from '../../../../../components';
import { useCurrentUser, useNode } from '../../../../../hooks';

export const Entities = () => {
  const { application, structure } = useParams();

  const [setSelected] = useOutletContext<[Dispatch<SetStateAction<string>>]>();
  const { data } = useNode(application, structure, { useErrorBoundary: true });
  const { data: currentUser } = useCurrentUser();

  const showBrokerAcknowledgement = useMemo(
    () => currentUser?.user?.defaultGroup?.showBrokerAcknowledgement ?? false,
    [currentUser]
  );

  useEffect(() => {
    setSelected(structure || '');
  }, [setSelected, structure]);

  if (!data) {
    return <PageLoader isLoading={true} />;
  }

  // Note: ReactFlowProvider needs to be a parent of RoleTree as per: https://reactflow.dev/learn/troubleshooting#001
  return (
    <ReactFlowProvider>
      <RoleTree data={data} type={'readOnlyNode'} showBrokerAcknowledgement={showBrokerAcknowledgement} />
    </ReactFlowProvider>
  );
};
export default Entities;
