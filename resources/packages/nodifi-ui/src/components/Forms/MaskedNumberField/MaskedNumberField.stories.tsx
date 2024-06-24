import { FieldWrapper } from '@/components';
import { InputAdornment } from '@mui/material';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';
import { MaskedNumberField } from './MaskedNumberField.component';

const meta = {
  title: 'Components/Form/Masked Number Field',
  component: MaskedNumberField,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof MaskedNumberField>;

type Story = StoryObj<typeof MaskedNumberField>;

export default meta;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const { control } = useForm<{ maskedValue: string }>();

      return (
        <FieldWrapper
          label="Masked Number Field"
          fieldId="maskedValue"
          renderField={() => <Story args={{ control: control, name: 'maskedValue' }} />}
        />
      );
    },
  ],
};

export const Kilometers: Story = {
  decorators: [
    () => {
      const { control } = useForm<{ maskedValue: string }>();

      return (
        <MaskedNumberField
          control={control}
          name={'maskedValue'}
          InputProps={{
            endAdornment: <InputAdornment position="end">Kms</InputAdornment>,
          }}
        />
      );
    },
  ],
};

export const MaxLength: Story = {
  decorators: [
    () => {
      const { control } = useForm<{ maskedValue: string }>();

      return (
        <MaskedNumberField
          control={control}
          name={'maskedValue'}
          maxAllowedLength={5}
          InputProps={{
            endAdornment: <InputAdornment position="end">Kms</InputAdornment>,
          }}
        />
      );
    },
  ],
};
