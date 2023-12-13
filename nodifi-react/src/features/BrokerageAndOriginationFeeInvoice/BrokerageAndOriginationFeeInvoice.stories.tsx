import { ApplicationDataFactory, LenderDataFactory, LoanDataFactory } from '@/utils/Factories';
import { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { BrokerageAndOriginationFeeInvoice } from './BrokerageAndOriginationFeeInvoice.component';

const meta = {
  title: 'Features/Brokerage and Origination Fee Invoice/Brokerage and Origination Fee Invoice',
  component: BrokerageAndOriginationFeeInvoice,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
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
      http.get('/documents/brokerage-and-origination-invoice/suggested-target', () => {
        return HttpResponse.json({ target: 'Customer' });
      }),
      http.get('/documents/lenders', () => {
        return HttpResponse.json(LenderDataFactory.createMany(5));
      }),
      http.get('/applications/69a93505-8f2b-4bc1-8dd5-0f1539660770', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          loan: LoanDataFactory.create(),
        });
      }),
    ],
  },
};
