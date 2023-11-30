import { ServiceabilityCalculator } from '@/features';
import { withBaseProviders, withMockService } from '@/utils';
import { LenderResultsDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';

const meta = {
  title: 'Features/Serviceability Calculator/Serviceability Calculator',
  component: ServiceabilityCalculator,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story, args) => withBaseProviders(Story, { baseUrl: '', token: '' })(args) as ReactElement,
    withMockService,
  ],
} satisfies Meta<typeof ServiceabilityCalculator>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    mocks: [
      {
        method: 'post',
        endpoint: '/servicing-calculator',
        response: LenderResultsDataFactory.createMany(10),
      },
    ],
  },
};
