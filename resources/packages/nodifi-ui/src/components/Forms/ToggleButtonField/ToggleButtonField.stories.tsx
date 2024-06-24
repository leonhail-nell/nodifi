import { ToggleButton } from '@mui/material';
import { Meta, StoryObj } from '@storybook/react';
import { useForm } from 'react-hook-form';
import { ToggleButtonField } from './ToggleButtonField.component';

const meta = {
  title: 'Components/Form/Toggle Button Field',
  component: ToggleButtonField,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: '',
    },
  },
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof ToggleButtonField>;

type Story = StoryObj<typeof ToggleButtonField>;

export default meta;

export const Default: Story = {
  decorators: [
    () => {
      const { control } = useForm<{ boolean: boolean }>();

      return (
        <ToggleButtonField control={control} name={'boolean'}>
          <ToggleButton value={true}>$</ToggleButton>
          <ToggleButton value={false}>%</ToggleButton>
        </ToggleButtonField>
      );
    },
  ],
};
