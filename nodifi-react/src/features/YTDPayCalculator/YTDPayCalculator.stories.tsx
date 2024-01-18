import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { YTDPayCalculator } from './YTDPayCalculator.component';
import { YTDPayCalculatorOutput } from './YTDPayCalculator.fixtures';

const meta = {
  title: 'Features/YTD Pay Calculator/YTD Pay Calculator',
  component: YTDPayCalculator,
  decorators: [],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof YTDPayCalculator>;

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
      http.post('/calculators/ytd-wage', () => {
        return HttpResponse.json(YTDPayCalculatorOutput);
      }),
    ],
  },
};
