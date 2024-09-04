import { useRouter } from '@/hooks';
import { newReferralRoutes } from '@/routes';
import { UserDataFactory } from '@/utils/Factories';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router';

const meta = {
  title: 'Features/Asset Specialist Referral/Asset Specialist Referral',
  component: <></>,
  design: {
    type: 'figma',
    url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=5828%3A43014&mode=dev',
  },
  parameters: {
    layout: 'fullHeight',
  },
  tags: ['features', 'assets-specialist-referral'],
};

export const NewReferral: StoryObj = {
  decorators: [
    () => {
      const router = useRouter(newReferralRoutes(), ['/new-referral'], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`/users/current-user`, () => HttpResponse.json(UserDataFactory.testAdmin().toolsAccess().create())),
    ],
  },
};

export default meta;
