import { IntegrationTable, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';
import { ConnectorTypesData, UserConnectorTypesData } from './IntegrationTable.fixtures';

const meta = {
  title: 'Components/Blocks/Account Settings/Integration Table',
  component: IntegrationTable,
  decorators: [
    (Story: StoryFn) => (
      <PageContainer size="lg">
        <Story />
      </PageContainer>
    ),
  ],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22135-37957&mode=design&t=CS2i7QN5fN4jclGL-0',
    },
  },
} satisfies Meta<typeof IntegrationTable>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    userConnectors: UserConnectorTypesData,
    connectorTypes: ConnectorTypesData,
    onRowClick: (data) => data,
  },
};
