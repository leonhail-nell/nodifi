import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { SetPeopleSchemaType } from '@/schemas';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { SetPeopleDialog } from './SetPeopleDialog.component';

const meta = {
  title: 'Features/Enablement/Enablement Set People Dialog',
  component: SetPeopleDialog,
  decorators: [
    () => {
      const [open, ,] = useModal(Modal.SetPeopleDialog);
      const { addNotification } = useNotifications();

      const handleSetPeople = async (data: SetPeopleSchemaType) => {
        addNotification({
          title: `${data.primaryPerson} ${data.secondaryPerson}`,
          severity: 'info',
        });
      };

      return (
        <Stack alignContent={'center'}>
          <Button variant={'contained'} onClick={() => open()}>
            Set Applicant
          </Button>
          <SetPeopleDialog onSubmit={handleSetPeople} isForBusinessUse={false} />
        </Stack>
      );
    },
  ],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=32945-172349&node-type=canvas&t=tG0jz2XfRKD8GcEC-0',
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
            phone: '043453455555',
            email: 'jane@gmail.com',
          },
          {
            id: '456',
            kind: {
              id: '123',
              name: 'Individual',
            },
            name: 'John Doe',
            phone: '043453455555',
            email: 'john@gmail.com',
          },
        ]);
      }),
    ],
  },
  tags: ['autodocs', 'applicant'],
} satisfies Meta<typeof SetPeopleDialog>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    onSubmit: () => {},
    isForBusinessUse: false,
  },
};
