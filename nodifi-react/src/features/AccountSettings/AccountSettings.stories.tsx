import {
  ConnectorTypesData,
  UserConnectorTypesData,
} from '@/components/IntegrationSettings/IntegrationSettings.fixtures';
import { AccountSettingsFeature } from '@/features';
import { useRouter } from '@/hooks';
import { accountSettingsRoutes } from '@/routes';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';

const meta = {
  title: 'Features/Account Settings/Account Settings',
  component: AccountSettingsFeature,
  decorators: [
    () => {
      const router = useRouter(accountSettingsRoutes(), ['/settings'], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {},
  tags: ['autodocs', 'features', 'Account Settings'],
};

type Story = StoryObj<typeof AccountSettingsFeature>;

export default meta;

export const Default: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=21506-361445&mode=design&t=l37nWogbBlLbawAJ-0',
    },
    mocks: [
      http.get('account-settings/integrations', () => {
        return HttpResponse.json({ connectorTypes: ConnectorTypesData, userConnectors: UserConnectorTypesData });
      }),
      http.post('account-settings/integrations/add-connector', () => {
        return HttpResponse.json([]);
      }),
      http.put('account-settings/integrations', () => {
        return HttpResponse.json([]);
      }),
      http.delete('account-settings/integrations', () => {
        return HttpResponse.json([]);
      }),
    ],
  },
};
