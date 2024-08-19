import { NavigationSidebar } from '@/components';
import { useApplication, useNode } from '@/hooks';
import { TypeOfNodifiEnumValuesAppLoanType } from '@/types/enums';
import { Stack } from '@mui/material';
import { ReactElement, createContext, useContext } from 'react';
import { Outlet, useParams } from 'react-router-dom';

interface NavigationContextInterface {
  application: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData | null;
    type: Exclude<TypeOfNodifiEnumValuesAppLoanType, 'Business Funding' | 'Personal Loan'>;
  };
  node?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
  structure?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
}

export const NavigationContext = createContext<NavigationContextInterface | null>(null);

export const NavigationProvider = (): ReactElement => {
  const { application: applicationGuid, node: nodeId, structure: structureId } = useParams();
  const { data: application, isSuccess: applicationIsSuccess } = useApplication(applicationGuid, {
    useErrorBoundary: true,
  });
  const { data: node } = useNode(applicationGuid, nodeId);
  const { data: structure } = useNode(applicationGuid, structureId);

  if (!applicationIsSuccess) {
    return <></>;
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
