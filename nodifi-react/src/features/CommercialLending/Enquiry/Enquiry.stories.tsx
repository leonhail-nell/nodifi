import { BusinessDataFactory, LenderDataFactory, RoleDataFactory } from '@/utils/Factories';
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
      <MemoryRouter initialEntries={['/enquiry/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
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
      http.get('/key-contacts', () => {
        return HttpResponse.json([]);
      }),
      http.get('/documents/lenders', () => {
        return HttpResponse.json(LenderDataFactory.createMany(8));
      }),
      http.get('/entities', () => {
        return HttpResponse.json(BusinessDataFactory.createMany(6));
      }),
      http.get('/primary-borrower/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(null);
      }),
    ],
  },
};

export const WithInitialState: Story = {
  parameters: {
    mocks: [
      http.get('/key-contacts', () => {
        return HttpResponse.json(RoleDataFactory.examplePerson().createMany(5));
      }),
      http.delete('/key-contacts/*', () => {
        return HttpResponse.json([]);
      }),
      http.get('/documents/lenders', () => {
        return HttpResponse.json(LenderDataFactory.createMany(8));
      }),
      http.get('/entities', () => {
        return HttpResponse.json(BusinessDataFactory.createMany(6));
      }),
      http.get('/primary-borrower/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(BusinessDataFactory.create());
      }),
    ],
  },
};
