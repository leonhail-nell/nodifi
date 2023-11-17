import { MockClient, withBaseProviders, withNodifiTheme } from '@/utils';
import { withMemoryRouter } from '@/utils/common/withMemoryRouter';
import type { Args, StoryFn, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { BrokerHub } from './BrokerHub.component';
import { commercialResources, consumerResources } from './BrokerHub.fixtures';

const meta = {
  title: 'Features/Broker Hub/Broker Hub',
  component: BrokerHub,
  decorators: [
    (Story: StoryFn, args: Args) => withBaseProviders(Story, client)(args) as ReactElement,
    (Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/broker-hub'])(args) as ReactElement,
    withNodifiTheme,
  ],
  tags: ['features', 'brokerhub'],
};

const client = new MockClient();
client.mockEndpoint('get', 'run/broker-bible', {
  data: [...consumerResources, ...commercialResources],
});
client.mockEndpoint('get', 'run/broker-bible?for=lender_hub', {
  data: [...consumerResources, ...commercialResources],
});
client.mockEndpoint('get', 'lender-resources/box-token', {
  boxToken: 'box-token',
});

type Story = StoryObj<typeof BrokerHub>;

export default meta;

export const BrokerHubLanding: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1-94&mode=dev',
    },
  },
};
