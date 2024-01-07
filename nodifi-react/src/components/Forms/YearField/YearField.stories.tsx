import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';
import { FieldWrapper } from '../FieldWrapper';
import { YearField } from './YearField.component';

const meta = {
  title: 'Components/Form/Year Field',
  component: YearField,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=7159-129588',
    },
  },
  decorators: [],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof YearField>;

type Story = StoryObj<typeof YearField>;

export default meta;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const { control } = useForm<{ year: string }>({ values: { year: '2000' } });

      return (
        <FieldWrapper
          label="Year"
          fieldId="year"
          renderField={() => <Story args={{ id: 'year', control: control, name: 'year' }} />}
        />
      );
    },
  ],
};
