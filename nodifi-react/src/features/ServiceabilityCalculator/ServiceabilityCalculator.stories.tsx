import { ServiceabilityCalculator } from '@/features';
import { LenderResultsDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Features/Serviceability Calculator/Serviceability Calculator',
  component: ServiceabilityCalculator,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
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
      {
        method: 'post',
        endpoint: '/servicing-calculator',
        response: LenderResultsDataFactory.createMany(10),
      },
    ],
  },
};
