import { PageContainer } from '@/components';
import { IndividualDetailsDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { SendDocumentsIndividualDetails } from './SendDocumentsIndividualDetails.component';

const SendDocumentsIndividualData = IndividualDetailsDataFactory.create({ mobileNumber: '0400 000 000' });

const meta = {
  title: 'Features/Enablement/Send Documents Individual Details',
  component: SendDocumentsIndividualDetails,
  decorators: [
    (Story) => {
      return (
        <PageContainer disableGutters={false}>
          <Story />
        </PageContainer>
      );
    },
  ],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29937-579869&t=Qlf7hD9augZE8iKp-0',
    },
  },
  tags: ['autodocs', 'documents', 'fact-find', 'privacy'],
} satisfies Meta<typeof SendDocumentsIndividualDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    individual: SendDocumentsIndividualData,
    checked: false,
    onChange: () => console.log('details on change'),
  },
};
