import { zodResolver } from '@hookform/resolvers/zod';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { PeopleDetails } from './PeopleDetails.component';
import { peopleDetailsSchema } from './PeopleDetails.schema';

const meta = {
  title: 'Components/Blocks/People/People Details',
  component: PeopleDetails,
  tags: ['components', 'people', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<PeopleDetails>({
        resolver: zodResolver(peopleDetailsSchema),
        defaultValues: {
          personalDetails: {
            firstName: '',
            middleName: '',
            lastName: '',
            dateOfBirth: undefined,
            phone: '',
            otherPhone: '',
            email: '',
            gender: undefined,
            maritalStatus: undefined,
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
      url: '',
    },
  },
};

type Story = StoryObj<typeof PeopleDetails>;

export default meta;

export const Default: Story = {
  args: {},
};
