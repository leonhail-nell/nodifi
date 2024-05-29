import { IncomeSummary } from '@/components';
import { Meta, StoryObj } from '@storybook/react';
import { intervalToDuration } from 'date-fns';

const meta = {
  title: 'Components/Blocks/Income/Income Summary',
  component: IncomeSummary,
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=4679-63286&m=dev',
    },
  },
  tags: ['forms', 'autodocs', 'address'],
} satisfies Meta<typeof IncomeSummary>;

export default meta;

type Story = StoryObj<typeof meta>;

export const WithWarning = {
  args: {
    showWarning: true,
    totalMonthlyIncome: '$9,999,999.00',
    totalEmployment: intervalToDuration({ start: '2019-05-01', end: '2021-10-01' }),
  },
} satisfies Story;

export const WithoutWarning = {
  args: {
    ...WithWarning.args,
    showWarning: false,
  },
} satisfies Story;
