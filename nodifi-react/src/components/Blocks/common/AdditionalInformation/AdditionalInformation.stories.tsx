import { NodifiEnumKindsPurchase } from '@/types/enums';
import { SecuritiesFactory } from '@/utils/Factories';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button } from '@mui/material';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';
import { AdditionalInformation } from './AdditionalInformation.component';
import { additionalInformationSchema } from './AdditionalInformation.schema';

const additionalInformationStorySchema = z.object({
  additionalInformation: additionalInformationSchema,
});

const meta = {
  title: 'Components/Blocks/Common/Additional Information',
  component: AdditionalInformation,
  argTypes: {
    parentKindId: {
      options: [NodifiEnumKindsPurchase.MotorVehicle, NodifiEnumKindsPurchase.HeavyVehicles],
      control: { type: 'select' },
    },
  },
  tags: ['components', 'securities', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<AdditionalInformation>({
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
    security: SecuritiesFactory.create(),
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
    security: {
      ...SecuritiesFactory.create(),
      kind: {
        id: '9-2',
        name: 'Motor Vehicle',
      },
      parentKindId: '9-2',
    },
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
    security: {
      ...SecuritiesFactory.create(),
      kind: {
        id: '9-16',
        name: 'Heavy Vehicles',
      },
      parentKindId: '9-15',
    },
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
    security: {
      ...SecuritiesFactory.create(),
      kind: {
        id: '9-23',
        name: 'Agricultural Machinery',
      },
      parentKindId: '9-22',
    },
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
    security: {
      ...SecuritiesFactory.create(),
      kind: {
        id: '9-4',
        name: 'Leisure Goods',
      },
      parentKindId: '9-3',
    },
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
    security: {
      ...SecuritiesFactory.create(),
      kind: {
        id: '9-26',
        name: 'Other Equipment',
      },
      parentKindId: '9-25',
    },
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
    security: {
      ...SecuritiesFactory.create(),
      kind: {
        id: '9-24',
        name: 'Yellow Goods',
      },
      parentKindId: '9-24',
    },
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1450-252911&mode=dev',
    },
  },
};
