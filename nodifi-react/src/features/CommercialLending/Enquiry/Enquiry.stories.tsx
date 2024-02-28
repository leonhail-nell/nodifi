import {
  AutocompleteAddressFactory,
  BusinessDataFactory,
  LenderDataFactory,
  RoleDataFactory,
  SimpleAddressFactory,
} from '@/utils/Factories';
import type { StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { Enquiry } from './Enquiry.component';

const meta = {
  args: {
    application: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  title: 'Features/Commercial Lending/Enquiry',
  component: Enquiry,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/application/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/enquiry']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  design: {
    type: 'figma',
    url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=3992-263241&mode=dev',
  },
  tags: ['features', 'enquiry', 'autodocs'],
};

type Story = StoryObj<typeof Enquiry>;

export default meta;

export const WithoutInitialState: Story = {
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/enquiry/key-contacts', () => {
        return HttpResponse.json([]);
      }),
      http.get('/documents/lenders', () => {
        return HttpResponse.json(LenderDataFactory.createMany(8));
      }),
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/enquiry/entities', () => {
        return HttpResponse.json(BusinessDataFactory.createMany(6));
      }),
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/primary-borrower', () => {
        return HttpResponse.json(null);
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

export const WithInitialState: Story = {
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/enquiry/key-contacts', () => {
        return HttpResponse.json(RoleDataFactory.examplePerson().createMany(5));
      }),
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/enquiry/key-contacts/*', () => {
        return HttpResponse.json(RoleDataFactory.examplePerson().create());
      }),
      http.delete('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/enquiry/key-contacts/*', () => {
        return HttpResponse.json([]);
      }),
      http.get('/documents/lenders', () => {
        return HttpResponse.json(LenderDataFactory.createMany(8));
      }),
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/enquiry/entities', () => {
        return HttpResponse.json(BusinessDataFactory.createMany(6));
      }),
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/enquiry/primary-borrower/*', () => {
        return HttpResponse.json(BusinessDataFactory.create());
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
