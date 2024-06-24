import { Button, ButtonGroup, Stack, ToggleButton, ToggleButtonGroup } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { FieldWrapper } from './FieldWrapper';

const meta = {
  title: 'Components/Form/Buttons',
  component: Button,
  decorators: [],
  parameters: {
    layout: 'centered',
  },
  tags: ['forms', 'autodocs'],
} satisfies Meta<typeof Button>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    size: 'medium',
  },
  argTypes: {
    size: {
      options: ['small', 'medium', 'large'],
      control: { type: 'select' },
    },
  },
  render: (args) => (
    <Stack spacing={1}>
      <Button variant="contained" size={args.size}>
        Buttons
      </Button>
      <FieldWrapper
        fieldId="buttonGroup"
        label="Button Group"
        renderField={() => (
          <ButtonGroup fullWidth variant="contained">
            <Button size={args.size}>One</Button>
            <Button size={args.size}>Two</Button>
            <Button size={args.size}>Three</Button>
          </ButtonGroup>
        )}
      />
      <FieldWrapper
        fieldId="toggleButton"
        label="Toggle Button"
        renderField={() => (
          <ToggleButtonGroup fullWidth>
            <ToggleButton size={args.size} value={true}>
              Male
            </ToggleButton>
            <ToggleButton size={args.size} value={true}>
              Female
            </ToggleButton>
            <ToggleButton size={args.size} value={true}>
              Other
            </ToggleButton>
          </ToggleButtonGroup>
        )}
      />
    </Stack>
  ),
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/prl7nhk3TnYgd05GE2z4L5/myCRM-%7C-MUI-for-Figma-Material-UI-v5.14.0?node-id=6543%3A36648&mode=dev',
    },
  },
};
