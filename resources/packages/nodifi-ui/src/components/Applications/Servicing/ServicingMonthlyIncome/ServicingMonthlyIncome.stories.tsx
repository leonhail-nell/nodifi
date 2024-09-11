import { PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { ServicingMonthlyIncome, ServicingMonthlyIncomeProps } from './ServicingMonthlyIncome.component';
import { ServicingApplicationIncomeData } from './ServicingMonthlyIncome.fixture';

const meta = {
  component: ServicingMonthlyIncome,
  title: 'Features/Enablement/Servicing Monthly Income',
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
} satisfies Meta<typeof ServicingMonthlyIncome>;

type Story = StoryObj<typeof ServicingMonthlyIncome>;

export default meta;

export const Default: Story = {
  args: ServicingApplicationIncomeData as ServicingMonthlyIncomeProps,
};
