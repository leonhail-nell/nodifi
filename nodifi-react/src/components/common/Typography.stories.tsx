import { Box, Stack, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Typography/Typography',
  component: Typography,
  decorators: [],
  tags: ['autodocs'],
} satisfies Meta<typeof Typography>;

export default meta;

type Story = StoryObj<typeof meta>;

const typographyVariants = [
  'h1',
  'h2',
  'h3',
  'h4',
  'h5',
  'h6',
  'body1',
  'body2',
  'label',
  'subtitle1',
  'subtitle2',
  'caption',
  'overline',
] as const;

export const Default: Story = {
  render: () => {
    return (
      <Stack direction={'column'} spacing={2}>
        {typographyVariants.map((variant) => (
          <Box border={1} borderColor={grey[300]} boxShadow={3}>
            <Box bgcolor={grey[100]} padding={1}>
              <Typography variant="body2">{variant}</Typography>
            </Box>
            <Box padding={1}>
              <Typography variant={variant}>The quick brown fox jumps over the lazy dog.</Typography>
            </Box>
          </Box>
        ))}
      </Stack>
    );
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/prl7nhk3TnYgd05GE2z4L5/myCRM-%7C-MUI-for-Figma-Material-UI-v5.14.0?node-id=61%3A59113&mode=dev',
    },
  },
};
