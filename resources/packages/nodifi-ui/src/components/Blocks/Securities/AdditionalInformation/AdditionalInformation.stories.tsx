import { AdditionalInformation, AdditionalInformationType } from '@/components';
import { additionalInformationSchema } from '@/schemas';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';

const additionalInformationStorySchema = z.object({
  additionalInformation: additionalInformationSchema,
});

const meta = {
  title: 'Components/Blocks/Securities/Additional Information',
  component: AdditionalInformation,
  argTypes: {
    kindId: {
      options: NodifiEnumKindsPurchase,
      control: { type: 'select' },
    },
    parentKindId: {
      options: [
        NodifiEnumKindsPurchase.MotorVehicle,
        NodifiEnumKindsPurchase.LeisureGoods,
        NodifiEnumKindsPurchase.HeavyVehicles,
        NodifiEnumKindsPurchase.AgriculturalMachinery,
        NodifiEnumKindsPurchase.YellowGoods,
        NodifiEnumKindsPurchase.OtherEquipment,
      ],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.MotorVehicle]: 'Motor Vehicle',
          [NodifiEnumKindsPurchase.LeisureGoods]: 'Leisure Goods',
          [NodifiEnumKindsPurchase.HeavyVehicles]: 'Heavy Vehicles',
          [NodifiEnumKindsPurchase.AgriculturalMachinery]: 'Agricultural Machinery',
          [NodifiEnumKindsPurchase.YellowGoods]: 'Yellow Goods',
          [NodifiEnumKindsPurchase.OtherEquipment]: 'Other Equipment',
        },
      },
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
        </FormProvider>
      );
    },
  ],
};

type Story = StoryObj<typeof AdditionalInformation>;

export default meta;

export const Default: Story = {
  args: {
    kindId: NodifiEnumKindsPurchase.MotorVehicle,
    parentKindId: NodifiEnumKindsPurchase.MotorVehicle,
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
    kindId: NodifiEnumKindsPurchase.MotorVehicle,
    parentKindId: NodifiEnumKindsPurchase.MotorVehicle,
  },
  argTypes: {
    kindId: {
      options: [NodifiEnumKindsPurchase.MotorVehicle],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.MotorVehicle]: 'Motor Vehicle',
        },
      },
    },
    parentKindId: {
      options: [NodifiEnumKindsPurchase.MotorVehicle],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.MotorVehicle]: 'Motor Vehicle',
        },
      },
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
    kindId: NodifiEnumKindsPurchase.Bus,
    parentKindId: NodifiEnumKindsPurchase.HeavyVehicles,
  },
  argTypes: {
    kindId: {
      options: [
        NodifiEnumKindsPurchase.Bus,
        NodifiEnumKindsPurchase.Crane,
        NodifiEnumKindsPurchase.PrimeMover,
        NodifiEnumKindsPurchase.RigidTruck45t,
        NodifiEnumKindsPurchase.TrailerTruck,
      ],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.Bus]: 'Bus',
          [NodifiEnumKindsPurchase.Crane]: 'Crane',
          [NodifiEnumKindsPurchase.PrimeMover]: 'Prime Mover',
          [NodifiEnumKindsPurchase.RigidTruck45t]: 'Rigid Truck (> 4.5t)',
          [NodifiEnumKindsPurchase.TrailerTruck]: 'Trailer (Truck)',
        },
      },
    },
    parentKindId: {
      options: [NodifiEnumKindsPurchase.HeavyVehicles],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.HeavyVehicles]: 'Heavy Vehicles',
        },
      },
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
    kindId: NodifiEnumKindsPurchase.AgriculturalMachinery,
    parentKindId: NodifiEnumKindsPurchase.AgriculturalMachinery,
  },
  argTypes: {
    kindId: {
      options: [NodifiEnumKindsPurchase.AgriculturalMachinery],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.AgriculturalMachinery]: 'Agricultural Machinery',
        },
      },
    },
    parentKindId: {
      options: [NodifiEnumKindsPurchase.AgriculturalMachinery],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.AgriculturalMachinery]: 'Agricultural Machinery',
        },
      },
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
    kindId: NodifiEnumKindsPurchase.BoatMoared,
    parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
  },
  argTypes: {
    kindId: {
      options: [
        NodifiEnumKindsPurchase.BoatMoared,
        NodifiEnumKindsPurchase.BoatTrailered,
        NodifiEnumKindsPurchase.CamperTrailer,
        NodifiEnumKindsPurchase.Caravan,
        NodifiEnumKindsPurchase.HorseFloat,
        NodifiEnumKindsPurchase.Jetski,
        NodifiEnumKindsPurchase.LightTrailer,
        NodifiEnumKindsPurchase.MarineEngine,
        NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
        NodifiEnumKindsPurchase.Motorhome,
        NodifiEnumKindsPurchase.TrailBikeUnregistered,
      ],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.BoatMoared]: 'Boat (Moared)',
          [NodifiEnumKindsPurchase.BoatTrailered]: 'Boat (Trailered)',
          [NodifiEnumKindsPurchase.CamperTrailer]: 'Camper Trailer',
          [NodifiEnumKindsPurchase.Caravan]: 'Caravan',
          [NodifiEnumKindsPurchase.HorseFloat]: 'Horse Float',
          [NodifiEnumKindsPurchase.Jetski]: 'Jetski',
          [NodifiEnumKindsPurchase.LightTrailer]: 'Light Trailer',
          [NodifiEnumKindsPurchase.MarineEngine]: 'Marine Engine',
          [NodifiEnumKindsPurchase.MotorbikeRoadRegistered]: 'Motorbike (Road Registered)',
          [NodifiEnumKindsPurchase.Motorhome]: 'Motorhome',
          [NodifiEnumKindsPurchase.TrailBikeUnregistered]: 'Trail Bike (Unregistered)',
        },
      },
    },
    parentKindId: {
      options: [NodifiEnumKindsPurchase.LeisureGoods],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.LeisureGoods]: 'Leisure Goods',
        },
      },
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
    kindId: NodifiEnumKindsPurchase.ComputerHardware,
    parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
  },
  argTypes: {
    kindId: {
      options: [
        NodifiEnumKindsPurchase.ComputerHardware,
        NodifiEnumKindsPurchase.IndustrialPlantLathesEtc,
        NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc,
        NodifiEnumKindsPurchase.MedicalEquipment,
        NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc,
        NodifiEnumKindsPurchase.OtherNotListed,
        NodifiEnumKindsPurchase.POSSystems,
        NodifiEnumKindsPurchase.SolarEquipment,
      ],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.ComputerHardware]: 'Computer Hardware',
          [NodifiEnumKindsPurchase.IndustrialPlantLathesEtc]: 'Industrial Plant (Lathes etc)',
          [NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc]: 'Material Handling (Fork Lifts etc)',
          [NodifiEnumKindsPurchase.MedicalEquipment]: 'Medical Equipment',
          [NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc]: 'Office Equipment (Copiers etc)',
          [NodifiEnumKindsPurchase.OtherNotListed]: 'Other (Not Listed)',
          [NodifiEnumKindsPurchase.POSSystems]: 'POS Systems',
          [NodifiEnumKindsPurchase.SolarEquipment]: 'Solar Equipment',
        },
      },
    },
    parentKindId: {
      options: [NodifiEnumKindsPurchase.OtherEquipment],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.OtherEquipment]: 'Other Equipment',
        },
      },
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
    kindId: NodifiEnumKindsPurchase.YellowGoods,
    parentKindId: NodifiEnumKindsPurchase.YellowGoods,
  },
  argTypes: {
    kindId: {
      options: [NodifiEnumKindsPurchase.YellowGoods],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.YellowGoods]: 'Yellow Goods',
        },
      },
    },
    parentKindId: {
      options: [NodifiEnumKindsPurchase.YellowGoods],
      control: {
        type: 'select',
        labels: {
          [NodifiEnumKindsPurchase.YellowGoods]: 'Yellow Goods',
        },
      },
    },
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1450-252911&mode=dev',
    },
  },
};
