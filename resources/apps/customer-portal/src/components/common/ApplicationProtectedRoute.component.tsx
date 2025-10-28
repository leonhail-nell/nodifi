import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumApplicantType } from '@nodifi/types';
import { PageLoader, useApplication, useRouteMatch } from '@nodifi/ui';
import { useMemo } from 'react';
import { Navigate, Outlet, useParams } from 'react-router-dom';

export const ApplicationProtectedRoute = () => {
  const { application, structure } = useParams();
  const { routeMatch: isBankStatementRequest, pathname } = useRouteMatch([
    paths.applications.application.individual.bankStatements.path,
    paths.applications.application.business.entities.structure.bankStatements.path,
  ]);
  const { data: applicationData, isLoading } = useApplication(application || '');

  const isLockedIndividualApplication = useMemo(
    () =>
      applicationData?.applicantType === NodifiEnumApplicantType.Person &&
      (applicationData?.factFindLocked || !applicationData?.showFactFind),
    [applicationData?.applicantType, applicationData?.factFindLocked, applicationData?.showFactFind]
  );

  const isLockedBusinessApplication = useMemo(
    () =>
      applicationData?.applicantType === NodifiEnumApplicantType.Business &&
      applicationData?.isCommercial === true &&
      (applicationData?.factFindLocked || !applicationData?.showFactFind),
    [
      applicationData?.applicantType,
      applicationData?.factFindLocked,
      applicationData?.isCommercial,
      applicationData?.showFactFind,
    ]
  );

  const requiresRedirect = useMemo(
    () =>
      !pathname.includes(paths.applications.application.individual.href(application || '')) &&
      !pathname.includes(
        paths.applications.application.business.entities.structure.href(application || '', structure || '')
      ) &&
      !isBankStatementRequest,
    [pathname, application, structure, isBankStatementRequest]
  );

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  if (isLockedIndividualApplication && requiresRedirect) {
    return <Navigate to={paths.applications.application.individual.href(application || '')} />;
  }

  if (isLockedBusinessApplication && requiresRedirect) {
    return <Navigate to={paths.applications.application.business.href(application || '')} />;
  }

  return <Outlet />;
};
