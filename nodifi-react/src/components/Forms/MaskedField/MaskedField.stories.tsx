import { Meta, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';
import { MaskedField } from './MaskedField.component';

const meta = {
  title: 'Components/Form/Masked Field',
  component: MaskedField,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof MaskedField>;

type Story = StoryObj<typeof MaskedField>;

export default meta;

export const Default: Story = {
  decorators: [
    () => {
      const { control } = useForm<{ maskedValue: string }>();

      return <MaskedField control={control} name={'maskedValue'} format={'## ### ###'} />;
    },
  ],
};
