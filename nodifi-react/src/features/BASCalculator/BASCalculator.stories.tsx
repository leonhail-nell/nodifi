import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { BASCalculator } from './BASCalculator.component';
import { BASCalculatorOutput, BASCalculatorPDF } from './BASCalculator.fixtures';

const meta = {
  title: 'Features/BAS Profit Calculator/BAS Profit Calculator',
  component: BASCalculator,
  decorators: [],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof BASCalculator>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    disableMocks: true,
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1221%3A82222&mode=dev',
    },
    mocks: [
      http.post('/calculators/business-activity-statement', () => {
        return HttpResponse.json(BASCalculatorOutput);
      }),
      http.post('/calculators/business-activity-statement/download', () => {
        return HttpResponse.json(BASCalculatorPDF);
      }),
    ],
  },
};
