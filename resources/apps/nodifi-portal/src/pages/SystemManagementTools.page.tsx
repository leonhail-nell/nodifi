import { EnumsCrm } from '@nodifi/types';
import { useCurrentUser } from '@nodifi/ui';
import { MyCRMEmbeddedToolsPage } from './SystemManagement/MyCRMEmbeddedTools.page';
import { NodifiCRMEmbeddedToolsPage } from './SystemManagement/NodifiCRMEmbeddedTools.page';

const SystemManagementToolsPage = () => {
  const { data: currentUser } = useCurrentUser();

  return currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM ? (
    <MyCRMEmbeddedToolsPage />
  ) : (
    <NodifiCRMEmbeddedToolsPage />
  );
};

export default SystemManagementToolsPage;
