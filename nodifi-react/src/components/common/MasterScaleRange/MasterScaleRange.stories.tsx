import { MasterScaleRange } from '@/components';
import { Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/Masterscale Range',
  component: MasterScaleRange,
  tags: ['autodocs'],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=15585-319324&mode=design&t=mfaetDIcUev02HgI-0',
    },
  },
  decorators: [
    () => {
      return (
        <Stack width={'100%'} height={'100%'} justifyContent={'center'}>
          <Stack width={'100%'} maxWidth={720} alignSelf={'center'} spacing={2}>
            <MasterScaleRange value={1200} />
            <MasterScaleRange value={827} />
            <MasterScaleRange value={700} />
            <MasterScaleRange value={500} />
            <MasterScaleRange value={0} />
            <MasterScaleRange value={-200} />
          </Stack>
        </Stack>
      );
    },
  ],
} satisfies Meta<typeof MasterScaleRange>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    value: 0,
  },
};
