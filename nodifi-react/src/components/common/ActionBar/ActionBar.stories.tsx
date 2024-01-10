import { Delete } from '@mui/icons-material';
import type { Meta, StoryObj } from '@storybook/react';
import { ActionBar } from './ActionBar.component';

const meta = {
  title: 'Components/Common/Action Bar',
  component: ActionBar,
  decorators: [],
  tags: ['autodocs', 'blocks'],
} satisfies Meta<typeof ActionBar>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    primaryAction: {
      text: 'Next',
      onClick: () => {},
    },
  },
};

export const BackNext: Story = {
  args: {
    primaryAction: {
      text: 'Next',
      onClick: () => undefined,
    },
    tertiaryAction: {
      text: 'Back',
      onClick: () => undefined,
      buttonProps: {
        variant: 'light',
      },
    },
  },
};

export const DeleteCancelSave: Story = {
  args: {
    primaryAction: {
      text: 'Save',
      onClick: () => undefined,
    },
    secondaryAction: {
      text: 'Cancel',
      onClick: () => undefined,
      buttonProps: {
        variant: 'light',
      },
    },
    tertiaryAction: {
      text: 'Delete',
      icon: Delete,
      onClick: () => undefined,
      buttonProps: {
        color: 'error',
        variant: 'text',
      },
    },
  },
};
