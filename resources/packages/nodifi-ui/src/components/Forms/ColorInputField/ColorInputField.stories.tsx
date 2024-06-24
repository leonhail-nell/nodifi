import { ColorInputField, FieldWrapper } from '@/components';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Form/Color Input Field',
  component: ColorInputField,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=22167-131994&t=Qei8p2xzgj2OFPqa-0',
    },
  },
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof ColorInputField>;

type Story = StoryObj<typeof ColorInputField>;

export default meta;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const { control } = useForm<{ color: string }>();

      return (
        <FieldWrapper
          label="Color"
          fieldId="color"
          renderField={() => <Story args={{ id: 'color', control: control, name: 'color' }} />}
        />
      );
    },
  ],
};
