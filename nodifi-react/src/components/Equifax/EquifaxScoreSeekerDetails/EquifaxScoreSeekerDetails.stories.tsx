import { EquifaxThemeProvider } from '@/themes';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { EquifaxScoreSeekerDetails } from './EquifaxScoreSeekerDetails.component';

const meta = {
  component: EquifaxScoreSeekerDetails,
  title: 'Equifax/Equifax Score Seeker Details',
  tags: ['autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      return (
        <EquifaxThemeProvider>
          <Story />
        </EquifaxThemeProvider>
      );
    },
  ],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=15482-284039&mode=design&t=4PfzS7unNwXjvuBz-0',
    },
  },
} satisfies Meta<typeof EquifaxScoreSeekerDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    reportType: 'What If',
    accountType: 'Personal Loan (fixed term)',
    ammountRequired: {
      value: '55000.00',
      currency: '$55,000.00',
    },
    scorecards: [
      {
        scoreCardId: 'One Score',
        riskOdd: 44.02,
        score: 800,
      },
      {
        scoreCardId: 'Comprehensive',
        riskOdd: 44.02,
        score: 800,
      },
      {
        scoreCardId: 'Negative',
        riskOdd: 44.02,
        score: -100,
      },
    ],
    fileNumber: 'ABCDEF123456',
    user: 'Joe Broker',
    date: '2023-07-24 16:05:51',
    reference: 'ABCDEF123456',
  },
};
