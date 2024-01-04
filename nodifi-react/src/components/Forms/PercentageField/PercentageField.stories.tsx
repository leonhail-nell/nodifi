import { PercentageField } from '@/components';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Form/Percentage Field',
  component: PercentageField,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=7003%3A6861',
    },
  },
  decorators: [],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof PercentageField>;

type Story = StoryObj<typeof PercentageField>;

export default meta;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const { control } = useForm<{ percentage: string }>();

      return <Story args={{ name: 'percentage', control: control }} />;
    },
  ],
};
