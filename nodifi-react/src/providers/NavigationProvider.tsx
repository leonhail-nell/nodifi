import { NavigationSidebar } from '@/components';
import { useApplication, useNode } from '@/hooks';
import { Stack } from '@mui/material';
import { ReactElement, createContext, useContext } from 'react';
import { Outlet, useParams } from 'react-router-dom';

interface NavigationContextInterface {
  application?: string;
  entity?: string;
}

export const NavigationContext = createContext<NavigationContextInterface | null>(null);

export const NavigationProvider = (): ReactElement => {
  const { application, entity } = useParams();
  const { data: applicationData } = useApplication(application || '');
  const { data: nodeData } = useNode(entity || '');

  return (
    <NavigationContext.Provider value={{ application, entity }}>
      <Stack direction="row" height={'100%'} spacing={2}>
        <NavigationSidebar application={applicationData} node={nodeData} />
        <Outlet />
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
