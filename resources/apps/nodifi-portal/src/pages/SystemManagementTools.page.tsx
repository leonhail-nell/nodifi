import { MyCRMEmbeddedToolsPage } from '@nodifi/pages/SystemManagement/MyCRMEmbeddedTools.page';
import { NodifiCRMEmbeddedToolsPage } from '@nodifi/pages/SystemManagement/NodifiCRMEmbeddedTools.page';
import { EnumsCrm } from '@nodifi/types';
import { useCurrentUser } from '@nodifi/ui';

const SystemManagementToolsPage = () => {
  const { data: currentUser } = useCurrentUser();

  return currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM ? (
    <MyCRMEmbeddedToolsPage />
  ) : (
    <NodifiCRMEmbeddedToolsPage />
  );
};

export default SystemManagementToolsPage;
