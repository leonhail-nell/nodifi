import { TaxInvoiceRequestInvoiceTo } from '@/features';
import { MockClient, withBaseProviders, withNodifiTheme } from '@/utils';
import { CustomerDataFactory, LenderDataFactory, UserListDataFactory } from '@/utils/factories';
import { Container } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { TaxInvoiceRequestCopy } from './TaxInvoiceRequestCopy.component';

const client = new MockClient();

const meta = {
  title: 'Components/Documents/Tax Invoice Request Copy',
  component: TaxInvoiceRequestCopy,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story, args) => <Container maxWidth="md">{withBaseProviders(Story, client)(args) as ReactElement}</Container>,
    withNodifiTheme,
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof TaxInvoiceRequestCopy>;

type Story = StoryObj<typeof TaxInvoiceRequestCopy>;

export default meta;

export const ToCustomer: Story = {
  args: {
    replyTo: UserListDataFactory.create(),
    customer: CustomerDataFactory.person().create(),
    lender: LenderDataFactory.create(),
    invoiceTo: TaxInvoiceRequestInvoiceTo.Customer,
  },
};

export const ToLender: Story = {
  args: {
    replyTo: UserListDataFactory.create(),
    customer: CustomerDataFactory.business().create(),
    lender: LenderDataFactory.create(),
    invoiceTo: TaxInvoiceRequestInvoiceTo.Lender,
  },
};

export const NoCustomerToCustomer: Story = {
  args: {
    replyTo: UserListDataFactory.create(),
    customer: null,
    lender: LenderDataFactory.create(),
    invoiceTo: TaxInvoiceRequestInvoiceTo.Customer,
  },
};

export const NoCustomerToLender: Story = {
  args: {
    replyTo: UserListDataFactory.create(),
    customer: null,
    lender: LenderDataFactory.create(),
    invoiceTo: TaxInvoiceRequestInvoiceTo.Lender,
  },
};
