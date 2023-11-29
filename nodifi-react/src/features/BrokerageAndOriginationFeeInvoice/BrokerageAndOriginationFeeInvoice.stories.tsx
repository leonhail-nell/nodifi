import { withBaseProviders, withMockService, withNodifiTheme } from '@/utils';
import { ApplicationDataFactory, LenderDataFactory, LoanDataFactory } from '@/utils/Factories';
import { Container } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { BrokerageAndOriginationFeeInvoice } from './BrokerageAndOriginationFeeInvoice.component';

const meta = {
  title: 'Features/Brokerage and Origination Fee Invoice/Brokerage and Origination Fee Invoice',
  component: BrokerageAndOriginationFeeInvoice,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story, args) => (
      <Container maxWidth="md">
        {withBaseProviders(Story, { baseUrl: 'http://localhost/', token: '' })(args) as ReactElement}
      </Container>
    ),
    withNodifiTheme,
    withMockService,
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof BrokerageAndOriginationFeeInvoice>;

type Story = StoryObj<typeof BrokerageAndOriginationFeeInvoice>;

export default meta;

export const Default: Story = {
  args: {
    applicationGuid: '69a93505-8f2b-4bc1-8dd5-0f1539660770',
  },
  parameters: {
    mocks: [
      {
        method: 'get',
        endpoint: 'http://localhost/documents/brokerage-and-origination-invoice/suggested-target',
        response: { target: 'Customer' },
      },
      {
        method: 'get',
        endpoint: 'http://localhost/documents/lenders',
        response: LenderDataFactory.createMany(5),
      },
      {
        method: 'get',
        endpoint: 'http://localhost/applications/69a93505-8f2b-4bc1-8dd5-0f1539660770',
        response: {
          ...ApplicationDataFactory.create(),
          loan: LoanDataFactory.create(),
        },
      },
    ],
  },
};
