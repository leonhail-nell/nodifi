import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';
import { SimpleKYC } from './SimpleKYC.component';

import { useRouter } from '@/hooks';
import { simpleKYCRoutes } from '@/routes';
import {
  connectorsData,
  entitySearchData,
  generateAppFromSKYCData,
  generateSKYCData,
  individualSKYCData,
  initialData,
} from './SimpleKYC.fixtures';

const meta = {
  title: 'Features/Simple KYC/Simple KYC',
  component: SimpleKYC,
  decorators: [
    () => {
      const router = useRouter(simpleKYCRoutes(), ['/simplekyc'], true);

      return <RouterProvider router={router} />;
    },
  ],
  tags: ['features', 'SimpleKYC'],
};

type Story = StoryObj<typeof SimpleKYC>;

export default meta;

export const Default: Story = {
  args: {},
  parameters: {
    mocks: [
      http.get('/kyc?filter[per_page]=20', () => {
        return HttpResponse.json(initialData);
      }),
      http.get(`/connectors?users[]=123`, () => {
        return HttpResponse.json(connectorsData);
      }),
      http.get('/kyc/1C5vU1AdKfXh4BJxkraJ9J', () => {
        return HttpResponse.json(individualSKYCData);
      }),
      http.post('/kyc/search', () => {
        return HttpResponse.json(entitySearchData);
      }),
      http.post('/kyc/1ByrcUPpkpFvSsXTwY8jh3/applications', () => {
        return HttpResponse.json(generateAppFromSKYCData);
      }),
      http.post('/kyc', () => {
        return HttpResponse.json(generateSKYCData);
      }),
    ],
  },
};
