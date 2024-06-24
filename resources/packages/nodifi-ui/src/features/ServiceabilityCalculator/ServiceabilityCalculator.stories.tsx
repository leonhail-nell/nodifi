import { ServiceabilityCalculator } from '@/features';
import { LenderResultsDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';

const meta = {
  title: 'Features/Serviceability Calculator/Serviceability Calculator',
  component: ServiceabilityCalculator,
  decorators: [],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof ServiceabilityCalculator>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=6035-229630',
    },
    mocks: [
      http.post('/servicing-calculator', () => {
        return HttpResponse.json(LenderResultsDataFactory.createMany(10));
      }),
    ],
  },
};
