import { GlassGuide, GlassGuideProps } from '@/components';
import { withBaseProviders, withMockService, withNodifiTheme } from '@/utils';
import { Box, Button, Container, Drawer } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement, useState } from 'react';

const meta = {
  title: 'Features/Glasses Guide/Glasses Guide',
  component: GlassGuide,
  decorators: [
    (Story, args) => withBaseProviders(Story, { baseUrl: 'http://localhost/', token: '' })(args) as ReactElement,
    withNodifiTheme,
    withMockService,
  ],
  tags: ['autodocs', 'feature'],
  parameters: {
    mocks: [
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/years',
        response: [],
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/manufacturers',
        response: [],
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/models',
        response: [],
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/auto-details',
        response: [],
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/variants',
        response: [],
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/kilometer-adjustment',
        response: [],
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/vehicle-specification',
        response: [],
      },
    ],
  },
} satisfies Meta<typeof GlassGuide>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};

const Template = (props: GlassGuideProps) => {
  const [glassGuideOpen, setGlassGuideOpen] = useState(true);
  return (
    <>
      <Button variant="outlined" onClick={() => setGlassGuideOpen(!glassGuideOpen)}>
        Open Glass Guide
      </Button>
      <Drawer open={glassGuideOpen} anchor={'right'} ModalProps={{ onClose: () => setGlassGuideOpen(!glassGuideOpen) }}>
        <Box
          sx={{
            minWidth: 800,
            padding: 3,
          }}
        >
          <Container maxWidth={'md'}>
            <GlassGuide {...props} />
          </Container>
        </Box>
      </Drawer>
    </>
  );
};

export const InDrawer: Story = {
  render: (props) => <Template {...props} />,
};
