import type { Meta, StoryObj } from '@storybook/react';
import { ContentExplorer } from '.';

const meta = {
  title: 'Components/Documents/Content Explorer',
  component: ContentExplorer,
  parameters: {
    layout: 'fullscreen',
  },
  decorators: [],
} satisfies Meta<typeof ContentExplorer>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    boxToken: 'box-token',
    boxFolderId: 'folder-id',
  },
};
