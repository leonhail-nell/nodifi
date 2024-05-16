import { useRouter } from '@/hooks';
import { referralHubsRoutes } from '@/routes/referralHubs.routes';
import { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router';
import { ownerResponse, referralHubsResponse } from './fixtures/ReferralHubs.fixtures';

const meta = {
  title: 'Features/Referral Hubs/Referral Hubs',
  component: <></>,
  design: {
    type: 'figma',
    url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=24313-7605&m=dev',
  },
  parameters: {
    layout: 'fullHeight',
  },
  tags: ['feature', 'referral-hubs'],
};

export const ReferralHubsMarketplace: StoryObj = {
  decorators: [
    () => {
      const router = useRouter(referralHubsRoutes(), ['/referral-hubs'], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get('/referral-hubs', async () => {
        return HttpResponse.json(referralHubsResponse);
      }),
      http.get('/referral-hubs/*', async () => {
        return HttpResponse.json(referralHubsResponse.data[0]);
      }),
    ],
  },
};

export const ReferralHubAvailability: StoryObj = {
  decorators: [
    () => {
      const router = useRouter(referralHubsRoutes(), ['/referral-hubs/availability'], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get('/referral-hubs/owned', async () => {
        return HttpResponse.json(ownerResponse);
      }),
      http.post('referral-hubs/owned/toggle-availability', async () => {
        return HttpResponse.json();
      }),
    ],
  },
};

export default meta;
