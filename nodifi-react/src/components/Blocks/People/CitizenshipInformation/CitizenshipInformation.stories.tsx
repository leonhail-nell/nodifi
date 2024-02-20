import { CitizenshipInformation } from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { CitizenshipInformationSchemaType, citizenshipInformationSchema } from './CitizenshipInformation.schema';

const citizenshipInformationStorySchema = z.object({
  citizenshipInformation: citizenshipInformationSchema,
});

const meta = {
  title: 'Components/Blocks/People/Citizenship Information',
  component: CitizenshipInformation,
  tags: ['components', 'people', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<{ citizenshipInformation: CitizenshipInformationSchemaType }>({
        resolver: zodResolver(citizenshipInformationStorySchema),
        defaultValues: {
          citizenshipInformation: {
            primaryCountryOfCitizenship: null,
            secondaryCountryOfCitizenship: null,
            visa: null,
            visaExpiryDate: null,
          },
        },
        mode: 'onChange',
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1445-97776&mode=design&t=7wDZXVtPTtqoXh3w-0',
    },
  },
};

type Story = StoryObj<typeof CitizenshipInformation>;

export default meta;

export const Default: Story = {
  args: {},
};
