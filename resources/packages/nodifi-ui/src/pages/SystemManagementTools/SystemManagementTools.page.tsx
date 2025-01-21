import { useCurrentUser } from '@/hooks';
import { MyCRMEmbeddedToolsPage } from './MyCRMEmbeddedTools.page';
import { NodifiCRMEmbeddedToolsPage } from './NodifiCRMEmbeddedTools.page';
import { EnumsCrm } from '@/types/enums';

export const SystemManagementToolsPage = () => {
  const { data: currentUser } = useCurrentUser();

  return currentUser?.user?.defaultGroup?.crm === EnumsCrm.MyCRM ? <MyCRMEmbeddedToolsPage /> : <NodifiCRMEmbeddedToolsPage />;
};
