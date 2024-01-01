import { BaseDrawer, GlassGuide } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Button } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { GlassGuideFeature } from './GlassGuide.component';
import {
  GlassGuideAutoDetails,
  GlassGuideKilometerAdjustment,
  GlassGuideManufacturers,
  GlassGuideModels,
  GlassGuideVariant,
  GlassGuideVehicleSpecificationFixture,
  GlassGuideYears,
} from './GlassGuide.fixtures';

const meta = {
  title: 'Features/Glasses Guide/Glasses Guide',
  component: GlassGuideFeature,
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
        return HttpResponse.json(GlassGuideVehicleSpecificationFixture);
      }),
      http.get('/glass-guide/kilometer-adjustment', () => {
        return HttpResponse.json(GlassGuideKilometerAdjustment);
      }),
    ],
  },
} satisfies Meta<typeof GlassGuideFeature>;

export default meta;

type Story = StoryObj<typeof meta>;

const GlassGuideDrawer = () => {
  const [open, close, isOpen] = useModal(Modal.GlassGuideDrawer);

  const handleClick = () => {
    if (open) open();
  };

  return (
    <>
      <Button variant={'contained'} onClick={handleClick}>
        Open Glass Guide
      </Button>
      <BaseDrawer
        open={!!isOpen}
        title={'Test Dialog'}
        onClose={() => close()}
        actions={[
          {
            text: 'Close',
            onClick: () => close(),
          },
        ]}
      >
        <GlassGuide />
      </BaseDrawer>
    </>
  );
};

export const Default: Story = {};

export const Drawer: Story = {
  decorators: () => <GlassGuideDrawer />,
  parameters: {
    layout: 'centered',
  },
};
