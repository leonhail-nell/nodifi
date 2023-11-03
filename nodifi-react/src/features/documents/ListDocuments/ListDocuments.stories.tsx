import { EnumsDocument } from '@/types/enums';
import { MockClient, withBaseProviders, withNodifiTheme } from '@/utils';
import { Container } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { ListDocuments } from './ListDocuments.component';

const client = new MockClient().mockEndpoint('get', 'documents', [
  EnumsDocument.TaxInvoiceRequest,
  EnumsDocument.BestInterestDutyDocument,
  EnumsDocument.CreditProposalDisclosureDocument,
]);

const meta = {
  title: 'Feature/Documents/List Documents',
  component: ListDocuments,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story, args) => <Container maxWidth="md">{withBaseProviders(Story, client)(args) as ReactElement}</Container>,
    withNodifiTheme,
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof ListDocuments>;

type Story = StoryObj<typeof ListDocuments>;

export default meta;

export const Default: Story = {
  args: {
    applicationGuid: '69a93505-8f2b-4bc1-8dd5-0f1539660770',
  },
};
