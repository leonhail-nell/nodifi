import { EquifaxThemeProvider } from '@/themes';
import { Box, Button, Stack, Typography } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Equifax/Blocks/Equifax Welcome Content',
  tags: ['autodocs', 'blocks'],
  decorators: [
    () => {
      return (
        <EquifaxThemeProvider>
          <Stack spacing={2}>
            <Typography variant="h2">Welcome to Equifax Tools!</Typography>
            <Typography variant="h4" color="text.secondary" mb={3}>
              This feature is not currently enabled for your account.
            </Typography>
            <Typography variant="h3">How to enable access</Typography>
            <Typography variant="label">
              To get access to Equifax reports with your portal a group owner needs to accept the terms and conditions
              for this feature. Once enabled all staff under your account will have access to run Equifax reports and
              access reports run by other users under your account.
            </Typography>
            <Box>
              <Button
                data-testid={`page-enable-equifax-button`}
                component="button"
                variant="contained"
                sx={{ gap: 1 }}
                color="primary"
              >
                <Typography variant="button">Enable Equifax</Typography>
              </Button>
            </Box>
            <Typography variant="h3">Reports</Typography>
            <Typography variant="label">Once enabled you will have access to the following reports.</Typography>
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
