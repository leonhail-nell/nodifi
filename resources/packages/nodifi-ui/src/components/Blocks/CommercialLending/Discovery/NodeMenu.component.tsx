import { Menu, MenuItem } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  EnumsApplicableEntityType,
  NodifiEnumKindsBusiness,
  NodifiEnumKindsPart,
  TypeOfEnumsApplicableEntityType,
  TypeOfNodifiEnumKindsBusiness,
} from '@nodifi/types';
import { EntityStructurePartKind } from '../../../../types';

interface NodeMenuProps {
  type: Exclude<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  anchorEl: HTMLElement | null;
  onClose: () => void;
  onSelectIndividual?: (partKindId: EntityStructurePartKind) => void;
  onSelectBusiness?: (partKindId: EntityStructurePartKind) => void;
}

type MenuItemConfig = {
  label: string;
  entityType: TypeOfEnumsApplicableEntityType;
  partKindId: EntityStructurePartKind;
};

export const NodeMenu = ({ type, anchorEl, onClose, onSelectIndividual, onSelectBusiness }: NodeMenuProps) => {
  const open = Boolean(anchorEl);

  const menuItems: Record<string, MenuItemConfig[]> = {
    [NodifiEnumKindsBusiness.Company]: [
      {
        label: t(NodifiEnumKindsPart.Director, { ns: 'kinds' }),
        entityType: EnumsApplicableEntityType.Individual,
        partKindId: NodifiEnumKindsPart.Director,
      },
      {
        label: `${t(NodifiEnumKindsPart.BeneficialOwner, { ns: 'kinds' })} (Business)`,
        entityType: EnumsApplicableEntityType.Organisation,
        partKindId: NodifiEnumKindsPart.BeneficialOwner,
      },
      {
        label: `${t(NodifiEnumKindsPart.BeneficialOwner, { ns: 'kinds' })} (Individual)`,
        entityType: EnumsApplicableEntityType.Individual,
        partKindId: NodifiEnumKindsPart.BeneficialOwner,
      },
    ],
    [NodifiEnumKindsBusiness.Trust]: [
      {
        label: `${t(NodifiEnumKindsPart.Trustee, { ns: 'kinds' })} (Business)`,
        entityType: EnumsApplicableEntityType.Organisation,
        partKindId: NodifiEnumKindsPart.Trustee,
      },
      {
        label: `${t(NodifiEnumKindsPart.Trustee, { ns: 'kinds' })} (Individual)`,
        entityType: EnumsApplicableEntityType.Individual,
        partKindId: NodifiEnumKindsPart.Trustee,
      },
      {
        label: `${t(NodifiEnumKindsPart.BeneficialOwner, { ns: 'kinds' })} (Business)`,
        entityType: EnumsApplicableEntityType.Organisation,
        partKindId: NodifiEnumKindsPart.BeneficialOwner,
      },
      {
        label: `${t(NodifiEnumKindsPart.BeneficialOwner, { ns: 'kinds' })} (Individual)`,
        entityType: EnumsApplicableEntityType.Individual,
        partKindId: NodifiEnumKindsPart.BeneficialOwner,
      },
    ],
    [NodifiEnumKindsBusiness.Partnership]: [
      {
        label: `${t(NodifiEnumKindsPart.Partner, { ns: 'kinds' })} (Business)`,
        entityType: EnumsApplicableEntityType.Organisation,
        partKindId: NodifiEnumKindsPart.Partner,
      },
      {
        label: `${t(NodifiEnumKindsPart.Partner, { ns: 'kinds' })} (Individual)`,
        entityType: EnumsApplicableEntityType.Individual,
        partKindId: NodifiEnumKindsPart.Partner,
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
            if (item.entityType === EnumsApplicableEntityType.Individual) {
              onSelectIndividual?.(item.partKindId);
            } else {
              onSelectBusiness?.(item.partKindId);
            }
            onClose();
          }}
        >
          {item.label}
        </MenuItem>
      ))}
    </Menu>
  );
};
