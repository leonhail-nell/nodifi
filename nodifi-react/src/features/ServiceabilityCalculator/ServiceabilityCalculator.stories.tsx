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
      url: 'https://www.figma.com/file/MyzOd4YFDBnVRl70mKGLoC/Nodifi-Inertia-Frontend?type=design&node-id=2578-5180&mode=design&t=WugkK19rrKdxP49G-4',
    },
    mocks: [
      http.post('/servicing-calculator', () => {
        return HttpResponse.json(LenderResultsDataFactory.createMany(10));
      }),
    ],
  },
};
