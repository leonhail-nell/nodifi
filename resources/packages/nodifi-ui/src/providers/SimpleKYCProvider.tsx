import { SimpleKYCGroupSelectDialog } from '@/components/SimpleKYC';
import { useCurrentUser, useGenerateAppFromSimpleKYC, useUserConnectors } from '@/hooks';
import { SimpleKYCData } from '@/pages/SimpleKYC';
import { ReactElement, ReactNode, createContext, useContext, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

interface SimpleKYCContextInterface {
  selectedEntity: SimpleKYCData | null;
  setSelectedEntity: (entity: SimpleKYCData) => void;
  groupsDialog: boolean;
  setGroupsDialog: (dialog: boolean) => void;
  hasConnectors?: boolean;
  isReady?: boolean;
}

interface SimpleKYCProviderProps {
  children: ReactNode;
}

export const SimpleKYCHubContext = createContext<SimpleKYCContextInterface | null>(null);

export const SimpleKYCProvider = ({ children }: SimpleKYCProviderProps): ReactElement => {
  const { data: currentUser, isSuccess: isCurrentUserSuccess } = useCurrentUser();
  const { data: connectors, isSuccess: isConnectorsSuccess } = useUserConnectors({ 'users[]': currentUser?.user.id });
  const [selectedEntity, setSelectedEntity] = useState<SimpleKYCData | null>(null);
  const [groupsDialog, setGroupsDialog] = useState(false);
  const generateApp = useGenerateAppFromSimpleKYC(selectedEntity?.id ?? '');
  const navigate = useNavigate();

  const handleGroupSelect = async (group: App.Data.Groups.GroupData) => {
    const payload = {
      group: group?.id,
    };

    const response = await generateApp.mutateAsync(payload);

    setGroupsDialog(false);

    if (response?.data) {
      navigate(`/applications/${response.data.id}/edit`);
      navigate(0);
    } else {
      navigate(`/simplekyc`);
    }
  };

  const hasConnectors = useMemo(
    () => connectors?.data?.some((connector) => connector.type === 'connector-simple-kyc'),
    [connectors?.data]
  );

  const isReady = useMemo(
    () => isConnectorsSuccess && isCurrentUserSuccess,
    [isConnectorsSuccess, isCurrentUserSuccess]
  );

  const contextValue = useMemo(
    () => ({
      selectedEntity,
      setSelectedEntity,
      groupsDialog,
      setGroupsDialog,
      hasConnectors,
      isReady,
    }),
    [selectedEntity, setSelectedEntity, groupsDialog, setGroupsDialog, hasConnectors, isReady]
  );

  return (
    <SimpleKYCHubContext.Provider value={contextValue}>
      {isReady ? children : null}
      <SimpleKYCGroupSelectDialog
        dialog={groupsDialog}
        groups={currentUser?.user.groups ?? []}
        onSelect={handleGroupSelect}
        onClose={() => {
          setGroupsDialog(false);
        }}
      />
    </SimpleKYCHubContext.Provider>
  );
};

export const useSimpleKYCContext = () => {
  const context = useContext(SimpleKYCHubContext);

  if (!context) {
    throw new Error('useSimpleKYCContext must be used within a SimpleKYCProvider');
  }

  return context;
};
