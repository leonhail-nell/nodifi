import { withBaseProviders, withMockService, withNodifiTheme } from '@/utils';
import { withMemoryRouter } from '@/utils/common/withMemoryRouter';
import { Container } from '@mui/material';
import type { Args, StoryFn, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { BrokerHub } from './BrokerHub.component';
import { commercialResources, consumerResources } from './BrokerHub.fixtures';

const meta = {
  title: 'Features/Broker Hub/Broker Hub',
  component: BrokerHub,
  decorators: [
    (Story: StoryFn, args: Args) => (
      <Container sx={{ display: 'flex', height: '100vh' }}>
        {withBaseProviders(Story, { baseUrl: 'http://localhost/', token: '' })(args) as ReactElement}
      </Container>
    ),
    (Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/broker-hub'])(args) as ReactElement,
    withNodifiTheme,
    withMockService,
  ],
  tags: ['features', 'brokerhub'],
};

type Story = StoryObj<typeof BrokerHub>;

export default meta;

export const BrokerHubLanding: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1-94&mode=dev',
    },
    mocks: [
      {
        method: 'get',
        endpoint: 'http://localhost/lender-resources/broker-bible',
        response: { data: [...consumerResources, ...commercialResources] },
      },
    ],
  },
};
