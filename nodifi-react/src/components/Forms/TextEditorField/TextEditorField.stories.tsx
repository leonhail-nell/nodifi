import { TextEditorField } from '@/components';
import { Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Form/Text Editor Field',
  component: TextEditorField,
  decorators: [],
  parameters: {
    layout: 'centered',
  },
  tags: ['forms', 'autodocs'],
} satisfies Meta<typeof TextEditorField>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    editable: true,
    content: 'Text Editor Field',
    onChange: () => null,
  },
  render: (args) => (
    <Stack sx={{ width: 600 }} spacing={1}>
      <TextEditorField {...args}></TextEditorField>
    </Stack>
  ),
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1212-75821&mode=design&t=9eWZEYKzrcpJb61Z-0',
    },
  },
};
