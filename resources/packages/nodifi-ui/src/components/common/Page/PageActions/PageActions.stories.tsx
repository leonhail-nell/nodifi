import { PageActions } from '@/components';
import { Delete } from '@mui/icons-material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/Page Actions',
  component: PageActions,
  decorators: [],
  parameters: {
    layout: 'none',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=173-87890&mode=design&t=SunljwMh8tAJVcy5-0 ',
    },
  },
  tags: ['autodocs', 'blocks'],
} satisfies Meta<typeof PageActions>;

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
