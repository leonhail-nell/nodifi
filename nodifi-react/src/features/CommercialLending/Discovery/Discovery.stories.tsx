import { structure, structure2 } from '@/pages/CommercialLending/Discovery/mockStructure';
import { AutocompleteAddressFactory, SimpleAddressFactory } from '@/utils/Factories';
import type { StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { Discovery } from './Discovery.component';

const meta = {
  title: 'Features/Commercial Lending/Discovery',
  component: Discovery,
  design: {
    type: 'figma',
    url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=9748%3A115751&mode=dev',
  },
  parameters: {
    layout: 'fullHeight',
  },
  tags: ['features', 'enquiry', 'autodocs'],
};

type Story = StoryObj<typeof Discovery>;

export default meta;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/application/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/discovery/123']}>
        <Story />
      </MemoryRouter>
    ),
  ],
};

export const RoleTree: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/application/abc/discovery/3hJk9Pq7']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get(`/applications/abc/forms/role-tree`, async () => {
        return HttpResponse.json({ structures: [structure, structure2] });
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
    ],
  },
};

export const RoleTreeNoStructures: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/application/abc/discovery/3hJk9Pq7']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get(`/applications/abc/forms/role-tree`, async () => {
        return HttpResponse.json({ structures: [structure, structure2] });
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
    ],
  },
};

export const RoleTreeConsolidatedGroupOverview: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/application/abc/discovery/consolidated-group']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get(`/applications/abc/forms/role-tree`, async () => {
        return HttpResponse.json({ structures: [structure, structure2] });
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
    ],
  },
};

export const AddBusiness: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/application/abc/discovery/123/123/business/create']}>
        <Story />
      </MemoryRouter>
    ),
  ],
};

export const AddIndividual: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/application/abc/discovery/123/123/person/create']}>
        <Story />
      </MemoryRouter>
    ),
  ],
};
