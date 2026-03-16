import { useAuth } from '@nodifi/auth';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { EnumsCrm } from '@nodifi/types';
import { Navigate } from 'react-router';

export const UnauthenticatedRedirect = () => {
  const { crm } = useAuth();

  if (crm === EnumsCrm.NodifiCRM || crm === EnumsCrm.MyCRM) {
    return <Navigate to={paths.embedUnauthenticated.href()} />;
  }

  return <Navigate to={paths.login.href()} />;
};
