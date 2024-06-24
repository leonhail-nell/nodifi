import type { Meta, StoryObj } from '@storybook/react';
import { PageActionsMobile } from './PageActionsMobile.component';

const meta = {
  title: 'Components/Common/Page Actions Mobile',
  component: PageActionsMobile,
  decorators: [],
  tags: ['autodocs'],
  parameters: {
    layout: 'none',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1623%3A84386&mode=dev',
    },
  },
} satisfies Meta<typeof PageActionsMobile>;

export default meta;

type Story = StoryObj<typeof meta>;

export const SaveChanges: Story = {
  args: {
    type: 'save',
    onClick: () => undefined,
  },
};

export const Next: Story = {
  args: {
    type: 'next',
    onClick: () => undefined,
  },
};
