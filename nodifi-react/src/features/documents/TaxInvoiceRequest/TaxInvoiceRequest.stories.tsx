import { MockClient, withBaseProviders, withNodifiTheme } from '@/utils';
import { CustomerDataFactory, LenderDataFactory, UserDataFactory, UserListDataFactory } from '@/utils/factories';
import { Container } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { TaxInvoiceRequest } from './TaxInvoiceRequest.component';

const client = new MockClient()
  .mockEndpoint('get', 'users/accessible-users', UserListDataFactory.createMany(8))
  .mockEndpoint('get', 'users/current-user', UserDataFactory.create())
  .mockEndpoint('get', 'documents/tax-invoice-request/lenders', LenderDataFactory.createMany(5))
  .mockEndpoint(
    'get',
    'documents/tax-invoice-request/customer',
    CustomerDataFactory.person().create(),
    CustomerDataFactory.business().create(),
    null
  );

const meta = {
  title: 'Feature/Documents/Tax Invoice Request',
  component: TaxInvoiceRequest,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story, args) => <Container maxWidth="md">{withBaseProviders(Story, client)(args) as ReactElement}</Container>,
    withNodifiTheme,
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof TaxInvoiceRequest>;

type Story = StoryObj<typeof TaxInvoiceRequest>;

export default meta;

export const Default: Story = {
  args: {
    applicationGuid: '69a93505-8f2b-4bc1-8dd5-0f1539660770',
  },
};
