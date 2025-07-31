import { EnumsCrm } from '@nodifi/types';
import { useCurrentUser } from '../../hooks';
import { MyCRMEmbeddedToolsPage } from './MyCRMEmbeddedTools.page';
import { NodifiCRMEmbeddedToolsPage } from './NodifiCRMEmbeddedTools.page';

export const SystemManagementToolsPage = () => {
  const { data: currentUser } = useCurrentUser();

  return currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM ? (
    <MyCRMEmbeddedToolsPage />
  ) : (
    <NodifiCRMEmbeddedToolsPage />
  );
};
export default SystemManagementToolsPage;
