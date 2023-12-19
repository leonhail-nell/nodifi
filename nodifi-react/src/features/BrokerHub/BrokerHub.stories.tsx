import { Container } from '@mui/material';
import type { StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { BrokerHub } from './BrokerHub.component';
import { commercialResources, consumerResources } from './BrokerHub.fixtures';

const meta = {
  title: 'Features/Broker Hub/Broker Hub',
  component: BrokerHub,
  decorators: [
    (Story: StoryFn) => (
      <Container sx={{ display: 'flex', height: '100vh' }}>
        <MemoryRouter initialEntries={['/broker-hub']}>
          <Story />
        </MemoryRouter>
      </Container>
    ),
  ],
  tags: ['features', 'brokerhub', 'autodocs'],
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
      http.get(`/lender-resources/broker-bible`, () => {
        return HttpResponse.json({ data: [...consumerResources, ...commercialResources] });
      }),
    ],
  },
};
