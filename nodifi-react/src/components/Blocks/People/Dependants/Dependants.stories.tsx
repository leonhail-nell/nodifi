import { Dependants } from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { dependantsSchema } from './Dependants.schema';

const dependantsStorySchema = z.object({
  dependants: dependantsSchema,
});

const meta = {
  title: 'Components/Blocks/People/Dependants',
  component: Dependants,
  tags: ['components', 'people', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<Dependants>({
        resolver: zodResolver(dependantsStorySchema),
        defaultValues: {
          dependants: {
            numberOfDependants: undefined,
            ageOfDependants: [],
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
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1627-85278&mode=design&t=7wDZXVtPTtqoXh3w-0',
    },
  },
};

type Story = StoryObj<typeof Dependants>;

export default meta;

export const Default: Story = {
  args: {},
};
