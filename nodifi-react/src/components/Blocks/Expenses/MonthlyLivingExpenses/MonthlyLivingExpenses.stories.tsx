import { MonthlyLivingExpenses } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/Expenses/Monthly Living Expenses',
  component: MonthlyLivingExpenses,
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=2937%3A172944&mode=dev',
    },
  },
} satisfies Meta<typeof MonthlyLivingExpenses>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};
