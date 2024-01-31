import type { Meta, StoryObj } from '@storybook/react';
import { NavigationMobile } from './NavigationMobile.component';

const meta = {
  title: 'Components/Common/Navigation Mobile',
  component: NavigationMobile,
  decorators: [],
  tags: ['autodocs'],
  parameters: {
    layout: 'none',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1562%3A136941&mode=dev',
    },
  },
} satisfies Meta<typeof NavigationMobile>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};
