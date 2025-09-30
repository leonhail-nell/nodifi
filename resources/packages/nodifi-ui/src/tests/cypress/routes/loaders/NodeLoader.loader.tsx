import { Outlet, useParams } from 'react-router-dom';
import { useNode } from '../../../../hooks';

export const NodeLoader = () => {
  const { application, structure, node } = useParams();

  useNode(application, structure, { useErrorBoundary: true });
  useNode(application, node, { useErrorBoundary: true });

  return <Outlet />;
};
