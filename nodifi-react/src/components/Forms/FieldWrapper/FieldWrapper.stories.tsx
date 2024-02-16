import { TextField } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { FieldWrapper } from './';

const meta = {
  title: 'Components/Form/Field Wrapper',
  component: FieldWrapper,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['autodocs', 'form'],
} satisfies Meta<typeof FieldWrapper>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    fieldId: 'fieldId',
    label: 'Field Label',
    renderField: () => <TextField id="fieldId" />,
  },
};

export const WithHelpText: Story = {
  args: {
    ...Default.args,
    helpText: 'Field helper text displayed here',
  },
};

export const WithErrorText: Story = {
  args: {
    ...Default.args,
    error: true,
    errorMessage: 'Field error text displayed here',
  },
};

export const WithoutLabel: Story = {
  args: {
    fieldId: 'fieldId',
    renderField: () => <TextField id="fieldId" />,
    helpText: 'Field helper text displayed here',
  },
};

export const WithoutHelperText: Story = {
  args: {
    fieldId: 'fieldId',
    renderField: () => <TextField id="fieldId" />,
    disableHelperText: true,
  },
};
