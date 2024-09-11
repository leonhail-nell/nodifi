import { PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { ServicingMonthlyExpenses, ServicingMonthlyExpensesProps } from './ServicingMonthlyExpenses.component';
import { ServicingApplicationExpensesData } from './ServicingMonthlyExpenses.fixture';

const meta = {
  component: ServicingMonthlyExpenses,
  title: 'Features/Enablement/Servicing Monthly Expenses',
  decorators: [
    (Story) => (
      <PageContainer size={'xl'} disableGutters={false}>
        <Story />
      </PageContainer>
    ),
  ],
  parameters: {
    layout: 'fullWidth',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=32945-172740&node-type=CANVAS&t=2H8SfIJDsOXy007K-0',
    },
    mocks: [],
  },

  tags: ['features', 'servicing', 'income', 'autodocs'],
} satisfies Meta<typeof ServicingMonthlyExpenses>;

type Story = StoryObj<typeof ServicingMonthlyExpenses>;

export default meta;

export const Default: Story = {
  args: ServicingApplicationExpensesData as ServicingMonthlyExpensesProps,
};
