import { MasterScaleRange } from '@/components';
import { Stack } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';

const meta = {
  title: 'Equifax/Blocks/Equifax Masterscale Range',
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
    (Story: StoryFn) => {
      return (
        <Stack width={'100%'} height={'100%'} justifyContent={'center'}>
          <Stack width={'100%'} maxWidth={720} alignSelf={'center'} spacing={2}>
            <Story />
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
    value: 827,
  },
};
