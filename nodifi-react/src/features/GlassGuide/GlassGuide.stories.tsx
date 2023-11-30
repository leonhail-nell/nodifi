import { GlassGuide, GlassGuideProps } from '@/components';
import { withBaseProviders, withMockService } from '@/utils';
import { Box, Button, Container, Drawer } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement, useState } from 'react';
import {
  GlassGuideAutoDetails,
  GlassGuideKilometerAdjustment,
  GlassGuideManufacturers,
  GlassGuideModels,
  GlassGuideVariant,
  GlassGuideVehicleSpecification,
  GlassGuideYears,
} from './GlassGuide.fixtures';

const meta = {
  title: 'Features/Glasses Guide/Glasses Guide',
  component: GlassGuide,
  decorators: [
    (Story, args) => withBaseProviders(Story, { baseUrl: '', token: '' })(args) as ReactElement,
    withMockService,
  ],
  tags: ['autodocs', 'feature'],
  parameters: {
    mocks: [
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/years',
        response: GlassGuideYears,
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/manufacturers?year=2023',
        response: GlassGuideManufacturers,
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/models?year=2023&manufacturer=ABA',
        response: GlassGuideModels,
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/auto-details?year=2023&manufacturer=ABA&model=50E',
        response: GlassGuideAutoDetails,
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/variants?year=2023&manufacturer=ABA&model=50E',
        response: GlassGuideVariant,
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/vehicle-specification?nvic=0E3523',
        response: GlassGuideVehicleSpecification,
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/kilometer-adjustment?nvic=0E3423&averagekm=0&actualkm=0',
        response: GlassGuideKilometerAdjustment,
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
