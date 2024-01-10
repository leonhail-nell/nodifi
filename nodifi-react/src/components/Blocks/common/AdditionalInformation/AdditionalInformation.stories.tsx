import { AdditionalInformation, AdditionalInformationType, additionalInformationSchema } from '@/components';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button } from '@mui/material';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';

const additionalInformationStorySchema = z.object({
  additionalInformation: additionalInformationSchema,
});

const meta = {
  title: 'Components/Blocks/Common/Additional Information',
  component: AdditionalInformation,
  argTypes: {
    kindId: {
      options: NodifiEnumKindsPurchase,
      control: { type: 'select' },
    },
    parentKindId: {
      options: [NodifiEnumKindsPurchase.MotorVehicle, NodifiEnumKindsPurchase.HeavyVehicles],
      control: { type: 'select' },
    },
  },
  tags: ['components', 'securities', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<AdditionalInformationType>({
        resolver: zodResolver(additionalInformationStorySchema),
        defaultValues: {
          additionalInformation: {
            nvic: '',
            vin: '',
            serialNumber: '',
            engineNumber: '',
            hin: '',
            registrationNumber: '',
            registrationState: undefined,
            buildDate: undefined,
            complianceDate: undefined,
            colour: '',
            bodyType: undefined,
            transmission: undefined,
            odometer: undefined,
            hours: undefined,
            fuelType: undefined,
          },
        },
        mode: 'onBlur',
      });
      return (
        <FormProvider {...methods}>
          <Story />
          <Button onClick={() => methods.trigger('additionalInformation')}>Validate</Button>
        </FormProvider>
      );
    },
  ],
};

type Story = StoryObj<typeof AdditionalInformation>;

export default meta;

export const Default: Story = {
  args: {
    kindId: '9-2',
    parentKindId: '9-2',
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1449-251562',
    },
  },
};

export const MotorVehicle: Story = {
  args: {
    kindId: '9-2',
    parentKindId: '9-2',
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1449-251505',
    },
  },
};

export const HeavyVehicles: Story = {
  args: {
    kindId: '9-16',
    parentKindId: '9-15',
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1449-251563',
    },
  },
};

export const AgriculturalMachinery: Story = {
  args: {
    kindId: '9-23',
    parentKindId: '9-22',
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1450-255239&mode=dev',
    },
  },
};

export const LeisureGoods: Story = {
  args: {
    kindId: '9-4',
    parentKindId: '9-3',
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1450-253105&mode=dev',
    },
  },
};

export const OtherEquipment: Story = {
  args: {
    kindId: '9-26',
    parentKindId: '9-25',
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1450-255627&mode=dev',
    },
  },
};

export const YellowGoods: Story = {
  args: {
    kindId: '9-24',
    parentKindId: '9-24',
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1450-252911&mode=dev',
    },
  },
};
