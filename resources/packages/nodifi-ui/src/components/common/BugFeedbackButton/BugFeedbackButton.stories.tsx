import type { Meta, StoryObj } from '@storybook/react';
import { BugFeedbackButton } from './BugFeedbackButton.component';

const meta = {
  title: 'Components/Common/Bug Feedback Button',
  component: BugFeedbackButton,
  decorators: [],
  tags: ['autodocs', 'bug', 'feedback'],
  parameters: {
    layout: 'none',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=26774-46774&mode=design&t=oJzPvAiGjICDXcGQ-0',
    },
  },
} satisfies Meta<typeof BugFeedbackButton>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};
