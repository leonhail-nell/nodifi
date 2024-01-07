import { CurrencyField, FieldWrapper } from '@/components';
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
      const { control } = useForm<{ currency: string }>({ values: { currency: '20000.22' } });

      return (
        <FieldWrapper
          label="Income"
          fieldId="income"
          renderField={() => <Story args={{ id: 'income', control: control, name: 'currency' }} />}
        />
      );
    },
  ],
};
