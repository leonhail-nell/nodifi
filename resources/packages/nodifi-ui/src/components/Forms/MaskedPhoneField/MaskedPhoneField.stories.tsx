import { Meta, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';
import { MaskedPhoneField } from './MaskedPhoneField.component';

const meta = {
  title: 'Components/Form/Masked Phone Field',
  component: MaskedPhoneField,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof MaskedPhoneField>;

type Story = StoryObj<typeof MaskedPhoneField>;

export default meta;

export const Default: Story = {
  decorators: [
    () => {
      const { control } = useForm<{ maskedValue: string }>();

      return <MaskedPhoneField control={control} name={'maskedValue'} />;
    },
  ],
};
