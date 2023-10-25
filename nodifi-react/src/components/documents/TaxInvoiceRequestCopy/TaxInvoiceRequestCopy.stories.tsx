import { TaxInvoiceRequestInvoiceTo } from '@/features';
import { MockClient, withBaseProviders, withNodifiTheme } from '@/utils';
import { ExampleLenders, PersonCustomer, TestUsers } from '@/utils/http/fixtures';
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
    replyTo: TestUsers.at(0),
    customer: PersonCustomer,
    lender: ExampleLenders.at(0),
    invoiceTo: TaxInvoiceRequestInvoiceTo.Customer,
  },
};

export const ToLender: Story = {
  args: {
    replyTo: TestUsers.at(0),
    customer: PersonCustomer,
    lender: ExampleLenders.at(0),
    invoiceTo: TaxInvoiceRequestInvoiceTo.Lender,
  },
};

export const NoCustomerToCustomer: Story = {
  args: {
    replyTo: TestUsers.at(0),
    customer: null,
    lender: ExampleLenders.at(0),
    invoiceTo: TaxInvoiceRequestInvoiceTo.Customer,
  },
};

export const NoCustomerToLender: Story = {
  args: {
    replyTo: TestUsers.at(0),
    customer: null,
    lender: ExampleLenders.at(0),
    invoiceTo: TaxInvoiceRequestInvoiceTo.Lender,
  },
};
