import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useGuarantorRoleTree } from '../../../../hooks';

export const GuarantorLoader = () => {
  const { application, structure } = useParams();
  const { data, isFetching } = useGuarantorRoleTree(application, { useErrorBoundary: true });

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  if (data?.structures.length === 0) {
    return <Navigate to={'./no-guarantor'} />;
  }

  if (structure) {
    return <Navigate to={`role-tree/${structure}`} />;
  }

  if (data?.structures.at(0)?.id) {
    return <Navigate to={`role-tree/${data.structures.at(0)?.id}`} />;
  }
};
