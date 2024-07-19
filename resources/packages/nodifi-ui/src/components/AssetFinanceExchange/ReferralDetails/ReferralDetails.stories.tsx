import { ReferralDetails } from '@/components';
import { NodifiEnumValuesApplicationStage, NodifiEnumValuesApplicationStatus } from '@/types/enums';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Asset Finance Exchange/Referral Details',
  component: ReferralDetails,
  decorators: [],
  tags: ['autodocs', 'afx'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/Z1O3O3VewRDACkoJZKPLv8/Asset-Finance-Exchange?node-id=7-124434&t=UN8fmnU7NtGud5jy-0',
    },
  },
} satisfies Meta<typeof ReferralDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const WithStandardReferral: Story = {
  args: {
    referral: {
      id: '12345678',
      applicationGuid: '12345678',
      submittedBy: {
        id: '1',
        name: 'John Doe',
        email: 'john@doe.com',
      },
      submittedTo: {
        id: '2',
        name: 'Asset Finance Exchange',
        loanTypes: ['Consumer', 'Commercial'],
      },
      referralType: 'Tick n Flick',
      employerName: 'Nodifi',
      client: {
        firstName: 'Jane',
        lastName: 'Doe',
        mobile: '0400000000',
        phone: '0399999999',
        middleName: '',
        fullName: 'Jane Doe',
        email: 'jane@doe.com',
      },
      notes: 'My cool submission notes!',
      security: 'No',
      isForBusiness: false,
      proposedLoanAmount: {
        value: '10000',
        currency: '$10,000',
      },
      status: NodifiEnumValuesApplicationStatus.Review,
      stage: NodifiEnumValuesApplicationStage.AppDocsReceivedNotChecked,
      createdAt: '2024-07-01T00:00:00Z',
    },
  },
};
