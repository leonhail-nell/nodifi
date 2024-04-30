import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { WeightedAverageLeaseExpiry } from './WeightedAverageLeaseExpiry.component';

const meta = {
  title: 'Features/Weighted Average Lease Expiry/Weighted Average Lease Expiry',
  component: WeightedAverageLeaseExpiry,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/weighted-average-lease-expiry']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof WeightedAverageLeaseExpiry>;

export default meta;

type Story = StoryObj<typeof WeightedAverageLeaseExpiry>;

export const Default: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=24520-367903&mode=design&t=FEZf1IgRRn2H52za-0',
    },
  },
};
