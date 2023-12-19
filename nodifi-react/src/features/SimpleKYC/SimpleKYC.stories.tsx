import { withMemoryRouter } from '@/utils/common/withMemoryRouter';
import type { Args, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { ReactElement } from 'react';
import { SimpleKYC } from './SimpleKYC.component';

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
    (Story: StoryFn) => <Story />,
    (Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/simplekyc'])(args) as ReactElement,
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
