import { FinancialScorecard } from '@/features';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Features/Financial Scorecard/Financial Scorecard',
  component: FinancialScorecard,
  decorators: [],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof FinancialScorecard>;

export default meta;

type Story = StoryObj<typeof FinancialScorecard>;

export const Default: Story = {
  args: {},
  parameters: {},
};
