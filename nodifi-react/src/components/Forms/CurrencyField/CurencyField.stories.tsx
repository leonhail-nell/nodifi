import { CurrencyField } from '@/components';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Form/Currency Field',
  component: CurrencyField,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=7003%3A6863',
    },
  },
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof CurrencyField>;

type Story = StoryObj<typeof CurrencyField>;

export default meta;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const { control } = useForm<{ currency: string }>();

      return <Story args={{ name: 'currency', control: control }} />;
    },
  ],
};
