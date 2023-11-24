import { GlassGuide, GlassGuideProps } from '@/components';
import { MockClient, withBaseProviders, withNodifiTheme } from '@/utils';
import { Box, Button, Container, Drawer } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement, useState } from 'react';

const client = new MockClient()
  .mockEndpoint('get', '/glass-guide/years', [])
  .mockEndpoint('get', '/glass-guide/manufacturers', [])
  .mockEndpoint('get', '/glass-guide/models', [])
  .mockEndpoint('get', '/glass-guide/auto-details', [])
  .mockEndpoint('get', '/glass-guide/variants', [])
  .mockEndpoint('get', '/glass-guide/kilometer-adjustment', [])
  .mockEndpoint('get', '/glass-guide/vehicle-specification', []);

const meta = {
  title: 'Features/Glasses Guide/Glasses Guide',
  component: GlassGuide,
  decorators: [(Story, args) => withBaseProviders(Story, client)(args) as ReactElement, withNodifiTheme],
  tags: ['autodocs', 'feature'],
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
