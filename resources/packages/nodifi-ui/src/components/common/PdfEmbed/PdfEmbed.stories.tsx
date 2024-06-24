import { PdfEmbed } from '@/components';
import { Stack } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { pdfEmbedTestPdf } from './PdfEmbed.fixtures';

const meta = {
  title: 'Components/Common/PDF Embed',
  component: PdfEmbed,
  tags: ['autodocs'],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=14255-13877&mode=design&t=kpKHPtN4DJQKlmJM-0',
    },
  },
  decorators: [
    (Story: StoryFn) => {
      return (
        <Stack height={'100%'}>
          <Story />
        </Stack>
      );
    },
  ],
} satisfies Meta<typeof PdfEmbed>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    file: pdfEmbedTestPdf,
  },
};
