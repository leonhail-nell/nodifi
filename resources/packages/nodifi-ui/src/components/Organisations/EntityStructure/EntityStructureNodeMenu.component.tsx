import { Menu, MenuItem } from '@mui/material';
import {
  CrmEnumsEntityType,
  NodifiEnumKindsBusiness,
  NodifiEnumKindsPart,
  TypeOfNodifiEnumKindsBusiness,
} from '@nodifi/types';
import { EntityStructureNodeMenuData } from '../../../types';

interface EntityStructureNodeMenuProps {
  type: Exclude<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  anchorEl: HTMLElement | null;
  onClose: () => void;
  onSelect: (data: EntityStructureNodeMenuData) => void;
}

export const EntityStructureNodeMenu = ({ type, anchorEl, onClose, onSelect }: EntityStructureNodeMenuProps) => {
  const open = Boolean(anchorEl);

  const menuItems = {
    [NodifiEnumKindsBusiness.Company]: [
      {
        label: 'Director',
        type: CrmEnumsEntityType.Individual,
        kind: NodifiEnumKindsPart.Director,
      },
      {
        label: 'Beneficial Owner (Business)',
        type: CrmEnumsEntityType.Organisation,
        kind: NodifiEnumKindsPart.BeneficialOwner,
      },
      {
        label: 'Beneficial Owner (Individual)',
        type: CrmEnumsEntityType.Individual,
        kind: NodifiEnumKindsPart.BeneficialOwner,
      },
    ],
    [NodifiEnumKindsBusiness.Trust]: [
      {
        label: 'Trustee (Business)',
        type: CrmEnumsEntityType.Organisation,
        kind: NodifiEnumKindsPart.Trustee,
      },
      {
        label: 'Trustee (Individual)',
        type: CrmEnumsEntityType.Individual,
        kind: NodifiEnumKindsPart.Trustee,
      },
      {
        label: 'Beneficial Owner (Business)',
        type: CrmEnumsEntityType.Organisation,
        kind: NodifiEnumKindsPart.BeneficialOwner,
      },
      {
        label: 'Beneficial Owner (Individual)',
        type: CrmEnumsEntityType.Individual,
        kind: NodifiEnumKindsPart.BeneficialOwner,
      },
    ],
    [NodifiEnumKindsBusiness.Partnership]: [
      {
        label: 'Partner (Business)',
        type: CrmEnumsEntityType.Organisation,
        kind: NodifiEnumKindsPart.Partner,
      },
      {
        label: 'Partner (Individual)',
        type: CrmEnumsEntityType.Individual,
        kind: NodifiEnumKindsPart.Partner,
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
        <MenuItem
          key={idx}
          onClick={() => {
            onSelect(item);
            onClose();
          }}
        >
          {item.label}
        </MenuItem>
      ))}
    </Menu>
  );
};
