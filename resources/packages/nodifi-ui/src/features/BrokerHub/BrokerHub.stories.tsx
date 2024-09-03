import { BrokerHub } from '@/features';
import { useRouter } from '@/hooks';
import { brokerHubRoutes } from '@/routes';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';
import { data } from './BrokerHub.fixtures';

const meta = {
  title: 'Features/Broker Hub/Broker Hub',
  component: BrokerHub,
  decorators: [
    () => {
      const router = useRouter(brokerHubRoutes(), ['/broker-hub'], true);

      return <RouterProvider router={router} />;
    },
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
        return HttpResponse.json({ data });
      }),
    ],
  },
};
