import { Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { TypeOfNodifiEnumValuesAppLoanType } from '@nodifi/types';
import { createContext, useContext } from 'react';
import { Navigate, Outlet, useLocation, useParams } from 'react-router';
import { NavigationSidebar } from '../components';
import { useApplication, useNode } from '../hooks';

interface ApplicationNavigationContextInterface {
  application?: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData | null;
    type: TypeOfNodifiEnumValuesAppLoanType;
  };
  node?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
  structure?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
}

const ApplicationNavigationContext = createContext<ApplicationNavigationContextInterface | null>(null);

export const ApplicationNavigationProvider = () => {
  const { pathname } = useLocation();
  const { application: applicationGuid, node: nodeId, structure: structureId } = useParams();
  const { data: application, isSuccess: applicationIsSuccess } = useApplication(applicationGuid, {
    throwOnError: true,
  });
  const { data: node } = useNode(applicationGuid, nodeId);
  const { data: structure } = useNode(applicationGuid, structureId);

  if (applicationIsSuccess && !application?.applicantType) {
    throw new Error('Applicant Type is required.');
  }

  if (application?.applicationUserContext?.isEditApplicationDisabled) {
    return <Navigate to={paths.applications.application.href(applicationGuid || '')} replace />;
  }

  if (applicationIsSuccess && !pathname.includes(application.applicationFormType)) {
    return <Navigate to={`/applications/${applicationGuid}/${application.applicationFormType}`} replace />;
  }

  return (
    <ApplicationNavigationContext.Provider value={{ application, node, structure }}>
      <Stack direction="row" height={'100%'}>
        {applicationIsSuccess ? (
          <NavigationSidebar />
        ) : (
          <Stack
            direction="column"
            spacing={2}
            sx={(theme) => ({
              maxHeight: '100vh',
              paddingX: theme.spacing(2),
              paddingY: theme.spacing(3),
              width: theme.spacing(32),
              flexShrink: 0,
              backgroundColor: theme.palette.grey[100],
            })}
          />
        )}

        <Stack key={pathname} sx={{ maxHeight: '100vh', flexGrow: 1, overflow: 'auto' }}>
          <Outlet />
        </Stack>
      </Stack>
    </ApplicationNavigationContext.Provider>
  );
};

export const useApplicationNavigationContext = () => {
  const context = useContext(ApplicationNavigationContext);

  if (!context) {
    throw new Error('useApplicationNavigationContext must be used within a ApplicationNavigationProvider');
  }

  return context;
};
