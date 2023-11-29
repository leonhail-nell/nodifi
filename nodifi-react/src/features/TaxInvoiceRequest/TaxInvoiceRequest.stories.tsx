import { withBaseProviders, withMockService, withNodifiTheme } from '@/utils';
import { CustomerDataFactory, LenderDataFactory, UserDataFactory, UserListDataFactory } from '@/utils/Factories';
import { Container } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { TaxInvoiceRequest } from './TaxInvoiceRequest.component';

const meta = {
  title: 'Features/Tax Invoice Request/Tax Invoice Request',
  component: TaxInvoiceRequest,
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
} satisfies Meta<typeof TaxInvoiceRequest>;

type Story = StoryObj<typeof TaxInvoiceRequest>;

export default meta;

export const Default: Story = {
  args: {
    applicationGuid: '69a93505-8f2b-4bc1-8dd5-0f1539660770',
  },
  parameters: {
    mocks: [
      {
        method: 'get',
        endpoint: 'http://localhost/users/accessible-users',
        response: UserListDataFactory.createMany(8),
      },
      {
        method: 'get',
        endpoint: 'http://localhost/users/current-user',
        response: UserDataFactory.create(),
      },
      {
        method: 'get',
        endpoint: 'http://localhost/documents/lenders',
        response: LenderDataFactory.createMany(5),
      },
      {
        method: 'get',
        endpoint: 'http://localhost/documents/tax-invoice-request/customer',
        response: {
          ...CustomerDataFactory.person().create(),
          ...CustomerDataFactory.business().create(),
        },
      },
    ],
  },
};
