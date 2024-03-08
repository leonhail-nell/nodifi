import { NodifiEnumKindsBusiness, TypeOfNodifiEnumKindsBusiness } from '@/types/enums';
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
          type: 'Director',
          id: '3-4',
        },
      },
      {
        label: 'Shareholder (Business)',
        to: `${nodeId}/business/create`,
        state: {
          type: 'Shareholder',
          id: '4-2',
        },
      },
      {
        label: 'Shareholder (Individual)',
        to: `${nodeId}/person/create`,
        state: {
          type: 'Shareholder',
          id: '4-2',
        },
      },
    ],
    [NodifiEnumKindsBusiness.Trust]: [
      {
        label: 'Trustee (Business)',
        to: `${nodeId}/business/create`,
        state: {
          type: 'Trustee',
          id: '3-13',
        },
      },
      {
        label: 'Trustee (Individual)',
        to: `${nodeId}/person/create`,
        state: {
          type: 'Trustee',
          id: '3-13',
        },
      },
      {
        label: 'Beneficial Owner',
        to: `${nodeId}/person/create`,
        state: {
          type: 'Beneficial Owner',
          id: '3-3',
        },
      },
    ],
    [NodifiEnumKindsBusiness.Partnership]: [
      {
        label: 'Partner (Business)',
        to: `${nodeId}/business/create`,
        state: {
          type: 'Partner',
          id: '3-7',
        },
      },
      {
        label: 'Partner (Individual)',
        to: `${nodeId}/person/create`,
        state: {
          type: 'Partner',
          id: '3-7',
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
