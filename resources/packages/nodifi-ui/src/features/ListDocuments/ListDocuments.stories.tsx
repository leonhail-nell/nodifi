import { EnumsDocument } from '@/types/enums';
import { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { ListDocuments } from './ListDocuments.component';

const meta = {
  title: 'Features/List Documents/List Documents',
  component: ListDocuments,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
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
      http.get('/documents', () => {
        return HttpResponse.json([
          EnumsDocument.TaxInvoiceRequest,
          EnumsDocument.BestInterestDutyDocument,
          EnumsDocument.CreditProposalDisclosureDocument,
        ]);
      }),
    ],
  },
};
