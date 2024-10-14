import { NavigationSidebar } from '@/components';
import { ApplicationTypePathname } from '@/constants';
import { useApplication, useNode } from '@/hooks';
import { TypeOfNodifiEnumValuesAppLoanType } from '@/types/enums';
import { Stack } from '@mui/material';
import { createContext, useContext } from 'react';
import { Navigate, Outlet, useLocation, useParams } from 'react-router-dom';

interface NavigationContextInterface {
  application: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData | null;
    type: Exclude<TypeOfNodifiEnumValuesAppLoanType, 'Business Funding' | 'Personal Loan'>;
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
    return <></>;
  }

  if (!application.applicationType) {
    throw new Error('Application type is required.');
  }

  if (!pathname.includes(ApplicationTypePathname(application.applicationType))) {
    return (
      <Navigate
        to={`/v2/applications/${applicationGuid}/${ApplicationTypePathname(application.applicationType)}`}
        replace
      />
    );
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
