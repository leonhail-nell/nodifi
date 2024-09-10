import { ChangeApplicationStatusDialog } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Features/Enablement/Enablement Change Application Status',
  component: ChangeApplicationStatusDialog,
  decorators: [
    () => {
      const [open] = useModal(Modal.ChangeApplicationStatusDialog);

      return (
        <Stack alignContent={'center'}>
          <Button variant={'contained'} onClick={() => open()}>
            Edit Application Status
          </Button>
          <ChangeApplicationStatusDialog />
        </Stack>
      );
    },
  ],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29937-579869&t=Qlf7hD9augZE8iKp-0',
    },
  },
  tags: ['autodocs', 'application', 'status', 'stage'],
} satisfies Meta<typeof ChangeApplicationStatusDialog>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
