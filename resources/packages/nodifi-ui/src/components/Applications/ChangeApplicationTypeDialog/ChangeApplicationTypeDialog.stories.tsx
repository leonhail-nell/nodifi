import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { ApplicationDataFactory } from '@/utils/Factories';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { ChangeApplicationTypeDialog } from './ChangeApplicationTypeDialog.component';

const ApplicationData: App.Data.Applications.ApplicationData = ApplicationDataFactory.create();

const meta = {
  title: 'Features/Enablement/Enablement Change Application Type Dialog',
  component: ChangeApplicationTypeDialog,
  decorators: [
    () => {
      const [open, , isOpen] = useModal(Modal.ChangeApplicationTypeDialog);

      return (
        <Stack alignContent={'center'}>
          <Button variant={'contained'} onClick={() => open()}>
            Change Application Type {ApplicationData.applicationType}
          </Button>
          <ChangeApplicationTypeDialog open={isOpen} />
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
    mocks: [
      http.get(`applications/**/forms/role-tree/people/attached`, () => {
        return HttpResponse.json([
          {
            id: '123',
            kind: {
              id: '123',
              name: 'Individual',
            },
            name: 'Jane Doe',
            phone: '123',
            email: 'jane@gmail.com',
          },
          {
            id: '456',
            kind: {
              id: '123',
              name: 'Individual',
            },
            name: 'John Doe',
            phone: '456',
            email: 'john@gmail.com',
          },
        ]);
      }),
    ],
  },
  tags: ['autodocs', 'application', 'type'],
} satisfies Meta<typeof ChangeApplicationTypeDialog>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: { open: false },
};
