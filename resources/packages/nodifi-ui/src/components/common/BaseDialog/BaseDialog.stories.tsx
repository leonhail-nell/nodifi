import { Modal } from '@/constants';
import { useModal } from '@/hooks/common/useModal';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { BaseDialog } from './BaseDialog.component';

const meta = {
  title: 'Components/Common/Modals/Base Dialog',
  component: BaseDialog,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    () => {
      const [open, close, isOpen] = useModal(Modal.VehicleSpecificationDrawer);

      return (
        <Stack gap={2}>
          <Button variant={'contained'} onClick={() => open()}>
            Open Dialog
          </Button>
          <BaseDialog
            open={!!isOpen}
            title={'Test Dialog'}
            onClose={() => close()}
            actions={[
              {
                text: 'Close',
                onClick: () => close(),
              },
            ]}
          >
            <div>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et
              dolore magna aliqua. In aliquam sem fringilla ut. Et netus et malesuada fames ac turpis egestas. Tempus
              egestas sed sed risus pretium quam. Diam ut venenatis tellus in metus vulputate eu scelerisque. Sem
              viverra
            </div>
          </BaseDialog>
        </Stack>
      );
    },
  ],
  tags: ['autodocs', 'common', 'drawer'],
} satisfies Meta;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    open: false,
    onClose: () => undefined,
  },
};
