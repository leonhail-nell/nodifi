import { ReferenceEditor } from '@/components';
import { ReferenceEditorSchemaType, referenceEditorFormSchema } from '@/schemas';
import { NodifiEnumKindsReference } from '@/types/enums';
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
      const methods = useForm<ReferenceEditorSchemaType>({
        resolver: zodResolver(referenceEditorStorySchema),
        defaultValues: {
          relationship: undefined,
          businessName: '',
          name: '',
          phone: '',
          email: '',
          address: {
            placeId: '',
            streetNumber: '',
            streetName: '',
            streetType: '',
            suburb: '',
            state: '',
            postcode: '',
            fullAddress: '',
          },
        },
      });
      return (
        <FormProvider {...methods}>
          <Story />
          <Button onClick={() => methods.trigger()}>Validate</Button>
        </FormProvider>
      );
    },
  ],
} satisfies Meta<typeof ReferenceEditor>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    referenceBaseType: NodifiEnumKindsReference.Accountant,
  },
};

export const Landlord: Story = {
  args: {
    referenceBaseType: NodifiEnumKindsReference.Landlord,
  },
};

export const Business: Story = {
  args: {
    referenceBaseType: NodifiEnumKindsReference.Business,
  },
};

export const Personal: Story = {
  args: {
    referenceBaseType: NodifiEnumKindsReference.Personal,
  },
};
