import { PageContainer } from '@/components';
import { tickFlickCustomerDetailsFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button } from '@mui/material';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';
import { TickFlickCustomerDetailsForm } from './TickFlickCustomerDetailsForm.component';

const tickFlickCustomerDetailsFormStorySchema = z.object({
  customerDetails: tickFlickCustomerDetailsFormSchema,
});

const meta = {
  title: 'Components/Tick Flick/Tick Flick Customer Details Form',
  component: TickFlickCustomerDetailsForm,
  tags: ['components', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<TickFlickCustomerDetailsForm>({
        resolver: zodResolver(tickFlickCustomerDetailsFormStorySchema),
        defaultValues: {
          customerDetails: {
            firstName: undefined,
            lastName: undefined,
            mobileNumber: '',
            otherContactNumber: '',
            email: undefined,
            submissionNotes: undefined,
          },
        },
        mode: 'onChange',
      });
      return (
        <PageContainer size={'sm'}>
          <FormProvider {...methods}>
            <Story />
            <Button onClick={() => methods.trigger('customerDetails')}>Validate</Button>
          </FormProvider>
        </PageContainer>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=21045-292787&mode=design&t=y9vkLijd6ipdjBNn-0',
    },
  },
};

type Story = StoryObj<typeof TickFlickCustomerDetailsForm>;

export default meta;

export const Default: Story = {
  args: {},
};
