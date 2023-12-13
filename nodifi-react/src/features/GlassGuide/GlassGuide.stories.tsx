import { GlassGuide, GlassGuideProps } from '@/components';
import { Box, Button, Container, Drawer } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { useState } from 'react';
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
  decorators: [],
  tags: ['autodocs', 'feature'],
  parameters: {
    mocks: [
      http.get('/glass-guide/years', () => {
        return HttpResponse.json(GlassGuideYears);
      }),
      http.get('/glass-guide/manufacturers', () => {
        return HttpResponse.json(GlassGuideManufacturers);
      }),
      http.get('/glass-guide/models', () => {
        return HttpResponse.json(GlassGuideModels);
      }),
      http.get('/glass-guide/auto-details', () => {
        return HttpResponse.json(GlassGuideAutoDetails);
      }),
      http.get('/glass-guide/variants', () => {
        return HttpResponse.json(GlassGuideVariant);
      }),
      http.get('/glass-guide/vehicle-specification', () => {
        return HttpResponse.json(GlassGuideVehicleSpecification);
      }),
      http.get('/glass-guide/kilometer-adjustment', () => {
        return HttpResponse.json(GlassGuideKilometerAdjustment);
      }),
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
