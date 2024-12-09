import { NodifiIntegrations } from '@/constants';
import { useEmbed } from '@/hooks';
import { MyCRMEmbeddedToolsPage } from './MyCRMEmbeddedTools.page';
import { NodifiCRMEmbeddedToolsPage } from './NodifiCRMEmbeddedTools.page';

export const SystemManagementToolsPage = () => {
  const { isContext } = useEmbed();

  return isContext(NodifiIntegrations.mycrm) ? <MyCRMEmbeddedToolsPage /> : <NodifiCRMEmbeddedToolsPage />;
};
