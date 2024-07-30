import { IntegrationSettingsDrawer } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { useState } from 'react';
import { ConnectorTypeData, ConnectorTypesData, UserConnectorTypesData } from './IntegrationSettings.fixtures';

const meta = {
  title: 'Components/Integration Settings/Integration Settings Drawer',
  component: IntegrationSettingsDrawer,
  decorators: [
    () => {
      const [open] = useModal(Modal.IntegrationSettingsDrawer);
      const [connector, setConnector] = useState<App.Data.Integrations.ConnectorType | undefined>(undefined);

      return (
        <Stack gap={2} width={200} alignContent={'center'}>
          {ConnectorTypesData.map((connector) => (
            <Button
              variant={'contained'}
              key={connector.id}
              onClick={() => {
                setConnector(connector);
                open();
              }}
            >
              {connector.name}
            </Button>
          ))}
          {connector ? (
            <IntegrationSettingsDrawer
              connectorType={connector}
              userConnectors={UserConnectorTypesData}
              isLender={true}
            />
          ) : null}
        </Stack>
      );
    },
  ],
  tags: ['autodocs', 'abn'],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=21644-15760&mode=design&t=suQV9iJbTYFCwKWJ-0',
    },
  },
} satisfies Meta<typeof IntegrationSettingsDrawer>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: { connectorType: ConnectorTypeData, userConnectors: UserConnectorTypesData, isLender: true },
  parameters: {
    mocks: [
      http.post('account-settings/integrations/add-connector', () => {
        return HttpResponse.error();
      }),
      http.put('account-settings/integrations', () => {
        return HttpResponse.error();
      }),
      http.delete('account-settings/integrations', () => {
        return HttpResponse.error();
      }),
    ],
  },
};
