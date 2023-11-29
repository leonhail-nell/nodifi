import { EnumsDocument } from '@/types/enums';
import { withBaseProviders, withMockService, withNodifiTheme } from '@/utils';
import { Container } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { ListDocuments } from './ListDocuments.component';

const meta = {
  title: 'Features/List Documents/List Documents',
  component: ListDocuments,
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
} satisfies Meta<typeof ListDocuments>;

type Story = StoryObj<typeof ListDocuments>;

export default meta;

export const Default: Story = {
  args: {
    applicationGuid: '69a93505-8f2b-4bc1-8dd5-0f1539660770',
  },
  parameters: {
    mocks: [
      {
        method: 'get',
        endpoint: 'http://localhost/documents',
        response: [
          EnumsDocument.TaxInvoiceRequest,
          EnumsDocument.BestInterestDutyDocument,
          EnumsDocument.CreditProposalDisclosureDocument,
        ],
      },
    ],
  },
};
