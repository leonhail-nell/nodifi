import { createContext, useCallback, useContext, useMemo, useState } from 'react';
import { AddBusinessToEntityStructureDrawerContainer } from '../components/Applications/AddBusinessToEntityStructureDrawerContainer.component';
import { AddPersonToEntityStructureDrawerContainer } from '../components/Applications/AddPersonToEntityStructureDrawerContainer.component';
import { Modal } from '../constants';
import { useCurrentUser, useModal } from '../hooks';
import { EntityStructurePartKind } from '../types';

type RoleTreeDrawerActions = {
  onAddPerson: (parentPartId: string, partKindId: EntityStructurePartKind) => void;
  onAddBusiness: (parentPartId: string, partKindId: EntityStructurePartKind) => void;
};

const RoleTreeDrawerContext = createContext<RoleTreeDrawerActions | null>(null);

export const useRoleTreeDrawerActions = () => {
  const context = useContext(RoleTreeDrawerContext);
  if (!context) throw new Error('useRoleTreeDrawerActions must be used within a RoleTreeFlow component');
  return context;
};

type RoleTreeDrawerProviderProps = {
  application: string;
  children: React.ReactNode;
};

export const RoleTreeDrawerProvider = ({ application, children }: RoleTreeDrawerProviderProps) => {
  const { isNewCrm } = useCurrentUser();
  const [entityState, setEntityState] = useState<{
    parentPartId: string;
    partKindId: EntityStructurePartKind;
  } | null>(null);

  const [openPersonDrawer, closePersonDrawer, isPersonDrawerOpen] = useModal(Modal.AddStructureIndividualDrawer);
  const [openBusinessDrawer, closeBusinessDrawer, isBusinessDrawerOpen] = useModal(
    Modal.AddStructureOrganisationDrawer
  );

  const handleAddPerson = useCallback(
    (parentPartId: string, partKindId: EntityStructurePartKind) => {
      setEntityState({ parentPartId, partKindId });
      openPersonDrawer();
    },
    [openPersonDrawer]
  );

  const handleAddBusiness = useCallback(
    (parentPartId: string, partKindId: EntityStructurePartKind) => {
      setEntityState({ parentPartId, partKindId });
      openBusinessDrawer();
    },
    [openBusinessDrawer]
  );

  const handlePersonDrawerClose = useCallback(() => {
    closePersonDrawer();
    setEntityState(null);
  }, [closePersonDrawer]);

  const handleBusinessDrawerClose = useCallback(() => {
    closeBusinessDrawer();
    setEntityState(null);
  }, [closeBusinessDrawer]);

  const drawerActions = useMemo<RoleTreeDrawerActions>(
    () => ({ onAddPerson: handleAddPerson, onAddBusiness: handleAddBusiness }),
    [handleAddPerson, handleAddBusiness]
  );

  return (
    <RoleTreeDrawerContext.Provider value={drawerActions}>
      {children}

      {entityState?.partKindId && (
        <>
          <AddPersonToEntityStructureDrawerContainer
            open={isPersonDrawerOpen}
            onClose={handlePersonDrawerClose}
            application={application}
            parentPartId={entityState.parentPartId}
            partKindId={entityState.partKindId}
            onSuccess={handlePersonDrawerClose}
            canAccessCrm={isNewCrm}
          />

          <AddBusinessToEntityStructureDrawerContainer
            open={isBusinessDrawerOpen}
            onClose={handleBusinessDrawerClose}
            application={application}
            parentPartId={entityState.parentPartId}
            partKindId={entityState.partKindId}
            onSuccess={handleBusinessDrawerClose}
            canAccessCrm={isNewCrm}
          />
        </>
      )}
    </RoleTreeDrawerContext.Provider>
  );
};
