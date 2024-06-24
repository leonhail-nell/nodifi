import { NavigationSidebar } from '@/components';
import { useApplication, useNode } from '@/hooks';
import { TypeOfNodifiEnumValuesAppLoanType } from '@/types/enums';
import { Stack } from '@mui/material';
import { ReactElement, createContext, useContext } from 'react';
import { Outlet, useParams } from 'react-router-dom';

interface NavigationContextInterface {
  application?: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData | null;
    type: Exclude<TypeOfNodifiEnumValuesAppLoanType, 'Business Funding' | 'Personal Loan'>;
  };
  node?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
  structure?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
}

export const NavigationContext = createContext<NavigationContextInterface | null>(null);

export const NavigationProvider = (): ReactElement => {
  const { application, node, structure } = useParams();
  const { data: applicationData } = useApplication(application, { useErrorBoundary: true });
  const { data: nodeData } = useNode(application, node);
  const { data: structureData } = useNode(application, structure);

  return (
    <NavigationContext.Provider value={{ application: applicationData, node: nodeData, structure: structureData }}>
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
