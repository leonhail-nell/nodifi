import { ReferenceEditor } from '@/components';
import { referenceEditorFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';

const referenceEditorStorySchema = z.object({
  referenceEditor: referenceEditorFormSchema,
});

const meta = {
  title: 'Components/Blocks/References/Reference Editor',
  component: ReferenceEditor,
  tags: ['autodocs', 'blocks'],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1454%3A271390&mode=dev',
    },
  },
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<ReferenceEditor>({
        resolver: zodResolver(referenceEditorStorySchema),
        defaultValues: {
          referenceEditor: {
            relationship: undefined,
            businessName: '',
            contactName: '',
            contactPhone: '',
            email: '',
            address: '',
          },
        },
      });
      return (
        <FormProvider {...methods}>
          <Story />
          <Button onClick={() => methods.trigger('referenceEditor')}>Validate</Button>
        </FormProvider>
      );
    },
  ],
} satisfies Meta<typeof ReferenceEditor>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    referenceBaseType: 'Accountant',
  },
};

export const Landlord: Story = {
  args: {
    referenceBaseType: 'Landlord',
  },
};

export const Business: Story = {
  args: {
    referenceBaseType: 'Business',
  },
};

export const Personal: Story = {
  args: {
    referenceBaseType: 'Personal',
  },
};
