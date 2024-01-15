import { CustomerPriorities } from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { CustomerPrioritiesSchemaType, customerPrioritiesFormSchema } from './CustomerPriorities.schema';

const meta = {
  title: 'Components/Blocks/Preferences & Priorities/Customer Priorities',
  component: CustomerPriorities,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<CustomerPrioritiesSchemaType, CustomerPrioritiesSchemaType>({
        defaultValues: {
          customerPriorities: {
            customerPriorities: [],
            otherCustomerPriorities: '',
          },
        },
        resolver: zodResolver(customerPrioritiesFormSchema),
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
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=2937%3A172944&mode=dev',
    },
  },
} satisfies Meta<typeof CustomerPriorities>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};
