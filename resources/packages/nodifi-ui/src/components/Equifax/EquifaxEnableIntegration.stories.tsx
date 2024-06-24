import { LenderResultsLogo } from '@/constants';
import { EquifaxThemeProvider } from '@/themes';
import { Box, Checkbox, FormControlLabel, Stack, Typography } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Equifax/Blocks/Equifax Enable Integration',
  tags: ['autodocs', 'blocks'],
  decorators: [
    () => {
      return (
        <EquifaxThemeProvider>
          <Stack spacing={2}>
            <Box component={'img'} src={LenderResultsLogo.equifax} alt="Equifax" maxHeight={32} alignSelf={'start'} />
            <Typography variant="body1">
              By enabling the Equifax report integration you agree to being charged for each report run and the
              individual report pricing.
            </Typography>
            <Typography variant="body1">
              This integration can be disabled at any time from the integrations page under your user account.
            </Typography>
            <FormControlLabel control={<Checkbox />} label="Enable Equifax integration" />
          </Stack>
        </EquifaxThemeProvider>
      );
    },
  ],
} satisfies Meta;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
