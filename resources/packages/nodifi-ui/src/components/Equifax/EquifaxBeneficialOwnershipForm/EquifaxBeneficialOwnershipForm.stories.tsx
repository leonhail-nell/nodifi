import { EquifaxBeneficialOwnershipForm } from '@/components';
import { EquifaxBeneficialOwnershipFormSchema, EquifaxBeneficialOwnershipFormSchemaType } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Equifax/Blocks/Equifax Company Beneficial Ownership',
  tags: ['autodocs', 'blocks'],
  component: EquifaxBeneficialOwnershipForm,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxBeneficialOwnershipFormSchemaType>({
        defaultValues: {
          acn: undefined,
        },
        resolver: zodResolver(EquifaxBeneficialOwnershipFormSchema),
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
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=34800-23599&t=v3bSIqzIKnflmBj1-4',
    },
  },
} satisfies Meta<typeof EquifaxBeneficialOwnershipForm>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
