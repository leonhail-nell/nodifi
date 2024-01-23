import { CheckButton } from '@/components';
import { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Buttons/Check Button',
  component: CheckButton,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=682%3A99586&mode=dev',
    },
  },
  decorators: [],
  tags: ['buttons', 'autodocs'],
} satisfies Meta<typeof CheckButton>;

type Story = StoryObj<typeof CheckButton>;

export default meta;

export const Default: Story = {
  args: {
    title: 'Personal Details',
    subtitle: 'Secondary Details',
  },
};
