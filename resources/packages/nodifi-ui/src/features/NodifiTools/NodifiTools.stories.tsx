import { UserDataFactory } from '@/utils/Factories';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import {
  connectorsData,
  entitySearchData,
  generateAppFromSKYCData,
  generateSKYCData,
  individualSKYCData,
  initialData,
} from '../SimpleKYC/SimpleKYC.fixtures';
import { NodifiTools } from './NodifiTools.component';

const meta = {
  title: 'Features/Nodifi Tools/Nodifi Tools',
  component: NodifiTools,
  decorators: [],
  tags: ['features', 'nodifitools', 'autodocs'],
};

type Story = StoryObj<typeof NodifiTools>;

export default meta;

export const NodifiToolsLanding: Story = {
  args: {},
  render: () => {
    window.sessionStorage.removeItem('embed');
    return (
      <MemoryRouter initialEntries={['/tools']}>
        <NodifiTools />
      </MemoryRouter>
    );
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=5828%3A43014&mode=dev',
    },
    mocks: [
      http.get(`/users/current-user`, () => HttpResponse.json(UserDataFactory.testAdmin().toolsAccess().create())),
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

export const NodifiToolsLandingSalesforce: Story = {
  args: {},
  render: () => {
    return (
      <MemoryRouter initialEntries={['/tools?embed=salesforce']}>
        <NodifiTools />
      </MemoryRouter>
    );
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=5828%3A43014&mode=dev',
    },
    mocks: [
      http.get(`/users/current-user`, () => HttpResponse.json(UserDataFactory.testAdmin().toolsAccess().create())),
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
