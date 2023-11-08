import { MockClient, withBaseProviders, withNodifiTheme } from '@/utils';
import { ApplicationDataFactory, LenderDataFactory, LoanDataFactory } from '@/utils/factories';
import { Container } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { BrokerageAndOriginationFeeInvoice } from './BrokerageAndOriginationFeeInvoice.component';

const client = new MockClient()
  .mockEndpoint('get', 'documents/brokerage-and-origination-invoice/suggested-target', { target: 'Customer' })
  .mockEndpoint('get', 'documents/lenders', LenderDataFactory.createMany(5))
  .mockEndpoint('get', 'applications/69a93505-8f2b-4bc1-8dd5-0f1539660770', {
    ...ApplicationDataFactory.create(),
    loan: LoanDataFactory.create(),
  });

const meta = {
  title: 'Feature/Documents/Brokerage and Origination Fee Invoice',
  component: BrokerageAndOriginationFeeInvoice,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story, args) => <Container maxWidth="md">{withBaseProviders(Story, client)(args) as ReactElement}</Container>,
    withNodifiTheme,
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof BrokerageAndOriginationFeeInvoice>;

type Story = StoryObj<typeof BrokerageAndOriginationFeeInvoice>;

export default meta;

export const Default: Story = {
  args: {
    applicationGuid: '69a93505-8f2b-4bc1-8dd5-0f1539660770',
  },
};
