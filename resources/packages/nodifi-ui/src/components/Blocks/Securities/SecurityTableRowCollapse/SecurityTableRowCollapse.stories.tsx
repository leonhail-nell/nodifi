import { SecurityTableRowCollapse } from '@/components';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { SecuritiesFactory } from '@/utils/Factories';
import type { StoryObj } from '@storybook/react';

const security = SecuritiesFactory.create();

const meta = {
  title: 'Components/Blocks/Securities/Security Table Row Collapse',
  component: SecurityTableRowCollapse,
  tags: ['components', 'securities', 'autodocs', 'blocks'],
  decorators: [],
};

type Story = StoryObj<typeof SecurityTableRowCollapse>;

export default meta;

export const Default: Story = {
  args: {
    security: security,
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
      ...security,
      parentKindId: NodifiEnumKindsPurchase.MotorVehicle,
      kind: {
        id: NodifiEnumKindsPurchase.MotorVehicle,
        name: 'Motor Vehicle',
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

export const Bus: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.HeavyVehicles,
      kind: {
        id: NodifiEnumKindsPurchase.Bus,
        name: 'Bus',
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

export const Crane: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.HeavyVehicles,
      kind: {
        id: NodifiEnumKindsPurchase.Crane,
        name: 'Crane',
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

export const PrimeMover: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.HeavyVehicles,
      kind: {
        id: NodifiEnumKindsPurchase.PrimeMover,
        name: 'PrimeMover',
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

export const RigidTruck45t: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.HeavyVehicles,
      kind: {
        id: NodifiEnumKindsPurchase.RigidTruck45t,
        name: 'RigidTruck45t',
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

export const TrailerTruck: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.HeavyVehicles,
      kind: {
        id: NodifiEnumKindsPurchase.TrailerTruck,
        name: 'TrailerTruck',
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

export const AgriculturalMachinery: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.AgriculturalMachinery,
      kind: {
        id: NodifiEnumKindsPurchase.AgriculturalMachinery,
        name: 'AgriculturalMachinery',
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

export const BoatMoared: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.BoatMoared,
        name: 'BoatMoared',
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

export const BoatTrailered: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.BoatTrailered,
        name: 'BoatTrailered',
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

export const CamperTrailer: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.CamperTrailer,
        name: 'CamperTrailer',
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

export const Caravan: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.Caravan,
        name: 'Caravan',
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

export const HorseFloat: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.HorseFloat,
        name: 'HorseFloat',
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

export const Jetski: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.Jetski,
        name: 'Jetski',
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

export const LightTrailer: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.LightTrailer,
        name: 'LightTrailer',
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

export const MarineEngine: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.MarineEngine,
        name: 'MarineEngine',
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

export const MotorbikeRoadRegistered: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
        name: 'MotorbikeRoadRegistered',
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

export const Motorhome: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.Motorhome,
        name: 'Motorhome',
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

export const TrailBikeUnregistered: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.LeisureGoods,
      kind: {
        id: NodifiEnumKindsPurchase.TrailBikeUnregistered,
        name: 'TrailBikeUnregistered',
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

export const ComputerHardware: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
      kind: {
        id: NodifiEnumKindsPurchase.ComputerHardware,
        name: 'ComputerHardware',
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

export const IndustrialPlantLathesEtc: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
      kind: {
        id: NodifiEnumKindsPurchase.IndustrialPlantLathesEtc,
        name: 'IndustrialPlantLathesEtc',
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

export const MaterialHandlingForkLiftsEtc: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
      kind: {
        id: NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc,
        name: 'MaterialHandlingForkLiftsEtc',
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

export const MedicalEquipment: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
      kind: {
        id: NodifiEnumKindsPurchase.MedicalEquipment,
        name: 'MedicalEquipment',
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

export const OfficeEquipmentCopiersEtc: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
      kind: {
        id: NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc,
        name: 'OfficeEquipmentCopiersEtc',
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

export const OtherNotListed: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
      kind: {
        id: NodifiEnumKindsPurchase.OtherNotListed,
        name: 'OtherNotListed',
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

export const POSSystems: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
      kind: {
        id: NodifiEnumKindsPurchase.POSSystems,
        name: 'POSSystems',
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

export const SolarEquipment: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.OtherEquipment,
      kind: {
        id: NodifiEnumKindsPurchase.SolarEquipment,
        name: 'SolarEquipment',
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

export const YellowGoods: Story = {
  args: {
    security: {
      ...security,
      parentKindId: NodifiEnumKindsPurchase.YellowGoods,
      kind: {
        id: NodifiEnumKindsPurchase.YellowGoods,
        name: 'YellowGoods',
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
