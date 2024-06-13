import { EquifaxPPSRSearch } from '@/components';
import { EquifaxPPSRSearchSchema, EquifaxPPSRSearchSchemaType } from '@/schemas';
import { EquifaxEnumsCollateralClass, EquifaxEnumsSearchMethod } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Equifax/Blocks/Equifax PPSR Search',
  tags: ['autodocs', 'blocks'],
  component: EquifaxPPSRSearch,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxPPSRSearchSchemaType>({
        defaultValues: {
          searchMethod: EquifaxEnumsSearchMethod.SerialNumber,
          collateralClass: EquifaxEnumsCollateralClass.MotorVehicle,
          validateVIN: false,
        },
        resolver: zodResolver(EquifaxPPSRSearchSchema),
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=15482-311712&mode=design&t=qBPhrMSb7NIbbLFy-0',
    },
  },
} satisfies Meta<typeof EquifaxPPSRSearch>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
