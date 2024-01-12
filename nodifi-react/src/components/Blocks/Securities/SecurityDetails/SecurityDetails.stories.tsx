import { SecurityDetails } from '@/components';
import {
  GlassGuideAutoDetails,
  GlassGuideKilometerAdjustment,
  GlassGuideManufacturers,
  GlassGuideModels,
  GlassGuideVariant,
  GlassGuideVehicleSpecificationFixture,
  GlassGuideYears,
} from '@/features';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { securityDetailsSchema } from './SecurityDetails.schema';

const securityDetailsStorySchema = z.object({
  SecurityDetails: securityDetailsSchema,
});

const meta = {
  title: 'Components/Blocks/Securities/Security Details',
  component: SecurityDetails,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<SecurityDetails, SecurityDetails>({
        resolver: zodResolver(securityDetailsStorySchema),
        defaultValues: {
          securityDetails: {
            condition: undefined,
            nvic: '',
            yearOfManufacture: '',
            make: '',
            model: '',
            variant: '',
            vehicle: {
              nvic: '',
              model: '',
              name: '',
              rrp: '',
              year: '',
              tradeLow: '',
              trade: '',
              retail: '',
              classCode: '',
              className: '',
              releaseDate: '',
              adjustedKilometers: 0,
              averageKilometers: 0,
              averageKilometersFor: 0,
              averageKilometersThen: 0,
              calculatedKilometers: 0,
            },
          },
        },
        mode: 'onBlur',
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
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

export const MotorVehicleKind: Story = {
  args: {
    kind: NodifiEnumKindsPurchase.MotorVehicle,
  },
};
