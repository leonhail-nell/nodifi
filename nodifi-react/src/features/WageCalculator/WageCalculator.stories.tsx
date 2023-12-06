import type { Meta, StoryObj } from '@storybook/react';
import { WageCalculator } from './WageCalculator.component';
import { WageCalculatorOutput } from './WageCalculator.fixtures';

const meta = {
  title: 'Features/Wage Calculator/Wage Calculator',
  component: WageCalculator,
  decorators: [],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof WageCalculator>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1052%3A38510&mode=dev',
    },
    mocks: [
      {
        method: 'post',
        endpoint: '/calculators/ytd-wage',
        response: WageCalculatorOutput,
      },
    ],
  },
};
