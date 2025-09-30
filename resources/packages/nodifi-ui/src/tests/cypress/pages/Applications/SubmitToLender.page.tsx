import { ReactElement, useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useApplication, useCurrentUser, useGetLenderFlow } from '../../../../hooks';
import { useAuthTokenContext } from '../../../../providers';

export const SubmitToLender = (): ReactElement => {
  const { authToken } = useAuthTokenContext();
  const { application } = useParams();
  const { data: currentUser, isLoading: isLoadingCurrentUser } = useCurrentUser();
  const { data: applicationData, isLoading: isLoadingApplication } = useApplication(application);
  const { data: lenderFlow, isLoading: isLoadingLenderFlow } = useGetLenderFlow(application);

  const submitToLenderSource = useMemo(() => {
    const query = new URLSearchParams();
    query.set('auth_token', authToken ?? '');
    query.set('embed', 'nodifi');

    const userGroup = currentUser?.user.defaultGroup?.slug ?? 'nodifi';
    const baseUrl = `${currentUser?.tenant.nodifiCloudUrl ?? ''}/${userGroup}/flows/${lenderFlow?.flow}/first/${applicationData?.guid}`;

    return `${baseUrl}?${query.toString()}`;
  }, [authToken, currentUser?.user, currentUser?.tenant, applicationData?.guid, lenderFlow?.flow]);

  if (isLoadingCurrentUser || isLoadingApplication || isLoadingLenderFlow) {
    return <PageLoader isLoading />;
  }

  return (
    <iframe width={'100%'} height={'100%'} src={submitToLenderSource} title={'LMG Asset Finance Submit to Lender'} />
  );
};
export default SubmitToLender;
