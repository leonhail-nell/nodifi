import { CommercialAssetLoanDetails, FundingPositionTables, PageContainer } from '@/components';
import type { StoryObj } from '@storybook/react';

const meta = {
  component: FundingPositionTables,
  title: 'Features/Enablement/Funding Position',
  decorators: [
    () => {
      return (
        <PageContainer disableGutters={false}>
          <FundingPositionTables loan={CommercialAssetLoanDetails} />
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

type Story = StoryObj<typeof FundingPositionTables>;

export default meta;

export const Default: Story = {
  args: {
    loan: CommercialAssetLoanDetails,
  },
};
