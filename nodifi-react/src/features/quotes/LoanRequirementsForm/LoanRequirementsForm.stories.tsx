import { MockClient, withBaseProviders } from '@/utils';
import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { LoanRequirementsForm } from './LoanRequirementsForm.component';

const meta = {
  title: 'Features/Quotes/Loan Requirements Form',
  component: LoanRequirementsForm,
  parameters: {
    layout: 'centered',
  },
  decorators: [(Story, args) => withBaseProviders(Story, client)(args) as ReactElement, withNodifiTheme],
  tags: ['autodocs', 'quotes', 'form'],
} satisfies Meta<typeof LoanRequirementsForm>;

const client = new MockClient();

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
