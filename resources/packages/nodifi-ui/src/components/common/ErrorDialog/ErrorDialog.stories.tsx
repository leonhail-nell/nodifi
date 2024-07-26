import { ErrorDialog } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Button } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/Modals/Error Dialog',
  component: ErrorDialog,
  parameters: {
    layout: 'centered',
  },
  tags: ['autodocs', 'common'],
} satisfies Meta;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const [open, close, isOpen] = useModal(Modal.ErrorDialog);
      return (
        <>
          <Button onClick={open} variant="contained">
            Open
          </Button>
          <Story
            args={{
              open: !!isOpen,
              onClose: close,
              title: 'Error',
              description: 'This is a fatal error I would like to show you.',
            }}
          />
        </>
      );
    },
  ],
  args: {
    open: false,
    title: 'Error',
    description: 'This is a fatal error I would like to show you.',
    onClose: () => undefined,
  },
};
