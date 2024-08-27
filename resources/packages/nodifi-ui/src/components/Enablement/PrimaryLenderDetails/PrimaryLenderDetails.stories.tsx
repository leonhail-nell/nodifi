import { PageContainer, PrimaryLenderDetails } from '@/components';
import { LoanDataFactory } from '@/utils/Factories';
import type { StoryObj } from '@storybook/react';

const meta = {
  component: PrimaryLenderDetails,
  title: 'Features/Enablement/Primary Lender Details',
  decorators: [
    () => {
      return (
        <PageContainer disableGutters={false}>
          <PrimaryLenderDetails loan={LoanDataFactory.create()} />
        </PageContainer>
      );
    },
  ],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=32945-173494&t=7aZW3MoVaQCcuJ6G-0',
    },
  },
  tags: ['features', 'EnablementLoanSpecificDetails'],
};

type Story = StoryObj<typeof PrimaryLenderDetails>;

export default meta;

export const Default: Story = {
  args: {
    loan: LoanDataFactory.create(),
  },
};
