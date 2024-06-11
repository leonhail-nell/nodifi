import { CreateSms } from '@/components';
import { createSmsSchema, CreateSmsSchemaType } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Sms Widget/Create Sms Message',
  component: CreateSms,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<CreateSmsSchemaType, CreateSmsSchemaType>({
        defaultValues: {
          recipient: {
            id: '',
            name: '',
            mobilePhone: '',
          },
          message: '',
        },
        resolver: zodResolver(createSmsSchema),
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
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29425-518058&t=ohplGdU9AAuzA2lL-0',
    },
  },
} satisfies Meta<typeof CreateSms>;

export default meta;

type Story = StoryObj<typeof meta>;

export const EmptyList: Story = {};

export const WithData: Story = {
  args: {
    recipients: [
      {
        id: '1',
        name: 'John Doe',
        mobilePhone: '0412345689',
      },
      {
        id: '2',
        name: 'Jane Doe',
        mobilePhone: '+61412345689',
      },
    ],
  },
};
