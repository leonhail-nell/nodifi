import { NavigationSidebar } from '@/components';
import { useApplication, useNode } from '@/hooks';
import { ApplicationPath } from '@/pages';
import { TypeOfNodifiEnumValuesAppLoanType } from '@/types/enums';
import { Stack } from '@mui/material';
import { createContext, useContext } from 'react';
import { Navigate, Outlet, useLocation, useParams } from 'react-router-dom';

interface NavigationContextInterface {
  application: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData | null;
    type: TypeOfNodifiEnumValuesAppLoanType;
  };
  node?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
  structure?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
}

export const NavigationContext = createContext<NavigationContextInterface | null>(null);

export const NavigationProvider = () => {
  const { pathname } = useLocation();
  const { application: applicationGuid, node: nodeId, structure: structureId } = useParams();
  const { data: application, isSuccess: applicationIsSuccess } = useApplication(applicationGuid, {
    useErrorBoundary: true,
  });
  const { data: node } = useNode(applicationGuid, nodeId);
  const { data: structure } = useNode(applicationGuid, structureId);

  if (!applicationIsSuccess) {
    return (
      <Stack direction="row" height={'100%'}>
        <Stack
          direction="column"
          spacing={2}
          sx={(theme) => ({
            paddingX: theme.spacing(2),
            paddingY: theme.spacing(3),
            width: theme.spacing(32),
            flexShrink: 0,
            backgroundColor: theme.palette.grey[100],
          })}
        />

        <Stack sx={{ flexGrow: 1, overflow: 'auto' }}>
          <Outlet />
        </Stack>
      </Stack>
    );
  }

  if (!application.applicantType) {
    throw new Error('Applicant Type is required.');
  }

  if (!pathname.includes(ApplicationPath(application))) {
    return <Navigate to={`/v2/applications/${applicationGuid}/${ApplicationPath(application)}`} replace />;
  }

  return (
    <NavigationContext.Provider value={{ application, node, structure }}>
      <Stack direction="row" height={'100%'}>
        <NavigationSidebar />

        <Stack sx={{ flexGrow: 1, overflow: 'auto' }}>
          <Outlet />
        </Stack>
      </Stack>
    </NavigationContext.Provider>
  );
};

export const useNavigationContext = () => {
  const context = useContext(NavigationContext);

  if (!context) {
    throw new Error('useNavigationContext must be used within a NavigationProvider');
  }

  return context;
};
