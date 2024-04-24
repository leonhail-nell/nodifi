import { FinancialScorecard } from '@/features';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Features/Financial Scorecard/Financial Scorecard',
  component: FinancialScorecard,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/financial-scorecard']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof FinancialScorecard>;

export default meta;

type Story = StoryObj<typeof FinancialScorecard>;

export const Default: Story = {
  args: {},
  parameters: {},
};
