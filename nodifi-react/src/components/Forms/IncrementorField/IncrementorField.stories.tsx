import { FieldWrapper } from '@/components';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';
import { IncrementorField } from './IncrementorField.component';

const meta = {
  title: 'Components/Form/Incrementor Field',
  component: IncrementorField,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof IncrementorField>;

type Story = StoryObj<typeof IncrementorField>;

export default meta;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const { control } = useForm<{ incrementorValue: string }>();

      return (
        <FieldWrapper
          label="Incrementor Field"
          fieldId="incrementorValue"
          renderField={() => <Story args={{ control: control, name: 'incrementorValue', maxValue: 10, minValue: 0 }} />}
        />
      );
    },
  ],
};
