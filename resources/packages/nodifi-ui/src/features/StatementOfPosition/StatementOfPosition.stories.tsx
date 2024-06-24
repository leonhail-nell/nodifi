import type { Meta, StoryObj } from '@storybook/react';
import { StatementOfPosition } from './StatementOfPosition.component';

const meta = {
  title: 'Features/Statement of Position/Statement of Position',
  component: StatementOfPosition,
  decorators: [],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof StatementOfPosition>;

export default meta;

type Story = StoryObj<typeof StatementOfPosition>;

export const Default: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=17322-72081',
    },
  },
};
