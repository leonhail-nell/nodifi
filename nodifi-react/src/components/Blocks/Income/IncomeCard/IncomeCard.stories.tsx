import { IncomeCard } from '@/components';
import { AttachMoneyOutlined, HistoryOutlined } from '@mui/icons-material';
import { Box } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/Income/Income Card',
  component: IncomeCard,
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=558%3A58793',
    },
  },
  decorators: [
    (Story: React.ComponentType) => (
      <Box display={'flex'}>
        <Story />
      </Box>
    ),
  ],
  tags: ['autodocs'],
} satisfies Meta<typeof IncomeCard>;

export default meta;

type Story = StoryObj<typeof meta>;

export const TotalEmployment = {
  args: {
    title: 'Total Employment',
    value: '2 Years, 9 Months',
    icon: HistoryOutlined,
  },
} satisfies Story;

export const TotalMonthlyIncome = {
  args: {
    title: 'Total Monthly Income',
    value: '$9,999,999.00',
    icon: AttachMoneyOutlined,
  },
} satisfies Story;
