import AddCircleOutline from '@mui/icons-material/AddCircleOutline';
import { Box, BoxProps } from '@mui/material';
import { TypeOfNodifiEnumKindsBusiness } from '@nodifi/types';
import { useMenu } from '../../../../hooks';
import { EntityStructurePartKind } from '../../../../types';
import { Motion } from '../../../common/Motion';
import { NodeMenu } from './NodeMenu.component';

interface NodeControlProps {
  type: Exclude<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  sx: BoxProps['sx'];
  onSelectIndividual?: (partKindId: EntityStructurePartKind) => void;
  onSelectBusiness?: (partKindId: EntityStructurePartKind) => void;
}

export const NodeControl = ({ type, sx, onSelectIndividual, onSelectBusiness }: NodeControlProps) => {
  const { anchorEl, handleClick, handleClose, open } = useMenu();

  return (
    <>
      <Box onClick={handleClick} sx={{ fontSize: 30, borderRadius: '100%', cursor: 'pointer', ...sx }}>
        <Motion value={45} type={'rotate'} animate={open}>
          <AddCircleOutline
            color={open ? 'warning' : 'primary'}
            fontSize={'inherit'}
            sx={{ bgcolor: 'white', borderRadius: '100%' }}
          />
        </Motion>
      </Box>

      <NodeMenu
        type={type}
        anchorEl={anchorEl}
        onClose={handleClose}
        onSelectIndividual={onSelectIndividual}
        onSelectBusiness={onSelectBusiness}
      />
    </>
  );
};
