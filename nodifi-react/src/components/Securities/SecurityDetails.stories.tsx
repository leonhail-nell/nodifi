import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import {
  GlassGuideAutoDetails,
  GlassGuideKilometerAdjustment,
  GlassGuideManufacturers,
  GlassGuideModels,
  GlassGuideVariant,
  GlassGuideVehicleSpecificationFixture,
  GlassGuideYears,
} from '../../features/GlassGuide/GlassGuide.fixtures';
import { SecurityDetails } from './SecurityDetails.component';

const meta = {
  title: 'Components/Securities/Security Details',
  component: SecurityDetails,
  decorators: [],
  tags: ['autodocs', 'blocks'],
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
} satisfies Meta<typeof SecurityDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};
