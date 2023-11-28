import { MockClient, withBaseProviders } from '@/utils';
import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import { LenderResultsDataFactory } from '@/utils/factories';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { ServiceabilityCalculatorFormWrapper } from './ServiceabilityCalculator.component';

const client = new MockClient().mockEndpoint('post', 'servicing-calculator', LenderResultsDataFactory.createMany(10));
const meta = {
  title: 'Features/Serviceability Calculator/Serviceability Calculator',
  component: ServiceabilityCalculatorFormWrapper,
  parameters: {
    layout: 'centered',
  },
  decorators: [(Story, args) => withBaseProviders(Story, client)(args) as ReactElement, withNodifiTheme],
} satisfies Meta<typeof ServiceabilityCalculatorFormWrapper>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
