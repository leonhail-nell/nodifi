import { FieldWrapper } from '@/components';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';
import { MonthYearField } from './MonthYearField.component';

const meta = {
  title: 'Components/Form/Month Year Field',
  component: MonthYearField,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=7123-129406',
    },
  },
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof MonthYearField>;

type Story = StoryObj<typeof MonthYearField>;

export default meta;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const { control } = useForm<{ date: Date }>();

      return (
        <FieldWrapper
          label="Compliance Date"
          fieldId="complianceDate"
          renderField={() => <Story args={{ id: 'complianceDate', control: control, name: 'date' }} />}
        />
      );
    },
  ],
};
