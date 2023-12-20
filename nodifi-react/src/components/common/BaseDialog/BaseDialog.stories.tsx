import { useModal } from '@/hooks/common/useModal';
import { ModalType } from '@/providers/LayoutProvider.types';
import { Edit } from '@mui/icons-material';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { BaseDialog } from './BaseDialog.component';

const meta = {
  title: 'Components/Common/Base Dialog',
  component: BaseDialog,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story: StoryFn) => {
      const { open, close } = useModal(
        <div>
          Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
          magna aliqua. In aliquam sem fringilla ut. Et netus et malesuada fames ac turpis egestas. Tempus egestas sed
          sed risus pretium quam. Diam ut venenatis tellus in metus vulputate eu scelerisque. Sem viverra
        </div>,
        ModalType.Dialog,
        {
          title: 'Dialog Title',
          actions: [
            {
              text: 'Close',
              icon: Edit,
              onClick: () => close(),
            },
            {
              text: 'Submit',
              onClick: () => {
                close();
              },
            },
          ],
        }
      );

      return (
        <Stack gap={2}>
          <Button variant={'contained'} onClick={() => open()}>
            Open Dialog
          </Button>
          <Story />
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
