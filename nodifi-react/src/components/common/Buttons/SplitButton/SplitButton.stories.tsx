import { SplitButton } from '@/components';
import { Add, Edit } from '@mui/icons-material';
import { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Buttons/Split Button',
  component: SplitButton,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&mode=design&t=AwTYPsrbQIvHgKS6-0',
    },
  },
  decorators: [],
  tags: ['buttons', 'autodocs'],
} satisfies Meta<typeof SplitButton>;

type Story = StoryObj<typeof SplitButton>;

export default meta;

export const Default: Story = {
  args: {
    buttonText: 'Address',
    buttonProps: {
      startIcon: <Add />,
    },
    actions: [
      {
        title: 'Edit',
        icon: Edit,
        onClick: () => console.log('Edit'),
      },
    ],
  },
};
