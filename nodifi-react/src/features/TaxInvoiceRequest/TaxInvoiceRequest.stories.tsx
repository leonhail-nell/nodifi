import { CustomerDataFactory, LenderDataFactory, UserDataFactory, UserListDataFactory } from '@/utils/Factories';
import { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { TaxInvoiceRequest } from './TaxInvoiceRequest.component';

const meta = {
  title: 'Features/Tax Invoice Request/Tax Invoice Request',
  component: TaxInvoiceRequest,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof TaxInvoiceRequest>;

type Story = StoryObj<typeof TaxInvoiceRequest>;

export default meta;

export const Default: Story = {
  args: {
    applicationGuid: '69a93505-8f2b-4bc1-8dd5-0f1539660770',
  },
  parameters: {
    mocks: [
      http.get('/users/accessible-users', () => {
        return HttpResponse.json(UserListDataFactory.createMany(8));
      }),
      http.get('/users/current-user', () => {
        return HttpResponse.json(UserDataFactory.create());
      }),
      http.get('/documents/lenders', () => {
        return HttpResponse.json(LenderDataFactory.createMany(5));
      }),
      http.get('/documents/tax-invoice-request/customer', () => {
        return HttpResponse.json({
          ...CustomerDataFactory.person().create(),
          ...CustomerDataFactory.business().create(),
        });
      }),
    ],
  },
};
