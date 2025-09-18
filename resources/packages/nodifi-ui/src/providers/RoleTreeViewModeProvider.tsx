import { ReactElement, createContext, useContext, useMemo, useState } from 'react';
import { Outlet } from 'react-router-dom';
import { RoleTreeViewMode, RoleTreeViewModeProviderContext } from '../types';

const defaultRoleTreeViewModeContext: RoleTreeViewModeProviderContext = {
  viewMode: 'list',
  setViewMode: () => {},
  isListView: true,
  isTreeView: false,
};

export const RoleTreeViewModeContext = createContext<RoleTreeViewModeProviderContext>(defaultRoleTreeViewModeContext);

export const RoleTreeViewModeProvider = (): ReactElement => {
  const [viewMode, setViewMode] = useState<RoleTreeViewMode>('list');

  const contextValue = useMemo(
    () => ({
      viewMode,
      setViewMode,
      isListView: viewMode === 'list',
      isTreeView: viewMode === 'tree',
    }),
    [viewMode]
  );

  return (
    <RoleTreeViewModeContext.Provider value={contextValue}>
      <Outlet />
    </RoleTreeViewModeContext.Provider>
  );
};

export const useRoleTreeViewModeContext = () => {
  const context = useContext(RoleTreeViewModeContext);

  if (!context) {
    throw new Error('useRoleTreeViewModeContext must be used within a RoleTreeViewModeProvider');
  }

  return context;
};
