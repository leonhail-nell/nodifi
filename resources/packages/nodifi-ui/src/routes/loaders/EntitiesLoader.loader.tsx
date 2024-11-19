import { PageLoader } from '@/components';
import { useApplication, useRoleTree } from '@/hooks';
import { NodifiEnumApplicantType } from '@/types/enums';
import { Navigate, Outlet, useParams } from 'react-router-dom';

export const EntitiesLoader = () => {
  const { application, structure } = useParams();
  const { data } = useApplication(application);
  const { data: roleTree, isFetching } = useRoleTree(application, { useErrorBoundary: true });

  if (!data) {
    return null;
  }

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (!data.applicantType) {
    throw new Error('Applicant type is required.');
  }

  if (data.applicantType === NodifiEnumApplicantType.Person) {
    return <Navigate to="../loan-details" />;
  }

  if (!structure && roleTree?.structures.at(0)?.id) {
    return <Navigate to={`./${roleTree.structures.at(0)?.id}`} />;
  }

  return <Outlet />;
};
