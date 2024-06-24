import type { Meta, StoryObj } from '@storybook/react';
import { PrioritySelector } from './PrioritySelector.component';

const meta = {
  title: 'Components/Common/Priority Selector',
  component: PrioritySelector,
  decorators: [],
  tags: ['common'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=2604%3A339960&mode=dev',
    },
  },
} satisfies Meta<typeof PrioritySelector>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    rootLabel: 'Options',
    containerLabel: 'Customer Priorities',
    options: {
      root: [
        {
          id: 'Fast Settlement',
          value: 'fast-settlement',
        },
        {
          id: 'Loan Flexibility',
          value: 'loan-flexibility',
        },
        {
          id: 'Lowest Repayments',
          value: 'lowest-repayments',
        },
        {
          id: 'Low Early Payout Fees',
          value: 'low-early-payout-fees',
        },
        {
          id: 'Maximum Pre-Approval Limit',
          value: 'maximum-pre-approval-limit',
        },
      ],
      container: [],
    },
  },
};
