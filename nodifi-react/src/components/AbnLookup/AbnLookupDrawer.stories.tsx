import { AbnLookupDrawer } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/Factories';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';

const meta = {
  title: 'Components/Common/Modals/Abn Lookup Drawer',
  component: AbnLookupDrawer,
  decorators: [
    () => {
      const [open] = useModal(Modal.ABNLookupDrawer);

      return (
        <Stack gap={2} width={200} alignContent={'center'}>
          <Button variant={'contained'} onClick={() => open()}>
            Open Abn Lookup
          </Button>
          <AbnLookupDrawer />
        </Stack>
      );
    },
  ],
  tags: ['autodocs', 'abn'],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1816%3A189318',
    },
  },
} satisfies Meta<typeof AbnLookupDrawer>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1052-42692',
    },
    mocks: [
      http.get('/abr/search/abn', () => {
        return HttpResponse.json(BusinessEntityDataFactory.createMany(1));
      }),
      http.get('/abr/search/name', () => {
        return HttpResponse.json(SearchResultsDataFactory.createMany(150));
      }),
    ],
  },
};
