import { NodifiEnumKindsBusiness, NodifiEnumKindsPart, TypeOfNodifiEnumKindsBusiness } from '@/types/enums';
import { Menu, MenuItem } from '@mui/material';
import { Link } from 'react-router-dom';

export interface NodeMenuProps {
  nodeId: string;
  type: Exclude<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  anchorEl: HTMLElement | null;
  onClose: () => void;
}

export const NodeMenu = ({ nodeId, type, anchorEl, onClose }: NodeMenuProps) => {
  const open = Boolean(anchorEl);

  const menuItems = {
    [NodifiEnumKindsBusiness.Company]: [
      {
        label: 'Director',
        to: `${nodeId}/person/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.Director,
            name: 'Director',
          },
        },
      },
      {
        label: 'Beneficial Owner (Business)',
        to: `${nodeId}/business/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.BeneficialOwner,
            name: 'Beneficial Owner',
          },
        },
      },
      {
        label: 'Beneficial Owner (Individual)',
        to: `${nodeId}/person/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.BeneficialOwner,
            name: 'Beneficial Owner',
          },
        },
      },
    ],
    [NodifiEnumKindsBusiness.Trust]: [
      {
        label: 'Trustee (Business)',
        to: `${nodeId}/business/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.Trustee,
            name: 'Trustee',
          },
        },
      },
      {
        label: 'Trustee (Individual)',
        to: `${nodeId}/person/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.Trustee,
            name: 'Trustee',
          },
        },
      },
      {
        label: 'Beneficial Owner (Business)',
        to: `${nodeId}/business/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.BeneficialOwner,
            name: 'Beneficial Owner (Business)',
          },
        },
      },
      {
        label: 'Beneficial Owner (Individual)',
        to: `${nodeId}/person/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.BeneficialOwner,
            name: 'Beneficial Owner (Individual)',
          },
        },
      },
    ],
    [NodifiEnumKindsBusiness.Partnership]: [
      {
        label: 'Partner (Business)',
        to: `${nodeId}/business/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.Partner,
            name: 'Partner',
          },
        },
      },
      {
        label: 'Partner (Individual)',
        to: `${nodeId}/person/create`,
        state: {
          partKind: {
            id: NodifiEnumKindsPart.Partner,
            name: 'Partner',
          },
        },
      },
    ],
  };

  return (
    <Menu
      anchorEl={anchorEl}
      open={open}
      onClose={onClose}
      anchorOrigin={{
        vertical: 'bottom',
        horizontal: 'center',
      }}
      transformOrigin={{
        vertical: 'top',
        horizontal: 'center',
      }}
      elevation={8}
      slotProps={{ paper: { sx: { width: 280 } } }}
    >
      {menuItems[type].map((item, idx) => (
        <Link key={idx} to={item.to} state={item.state}>
          <MenuItem onClick={onClose}>{item.label}</MenuItem>
        </Link>
      ))}
    </Menu>
  );
};
