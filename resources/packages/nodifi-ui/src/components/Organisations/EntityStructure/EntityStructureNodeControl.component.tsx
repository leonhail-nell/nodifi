import Add from '@mui/icons-material/Add';
import AddCircleOutline from '@mui/icons-material/AddCircleOutline';
import { Box, BoxProps, IconButton } from '@mui/material';
import { TypeOfNodifiEnumKindsBusiness } from '@nodifi/types';
import { useMenu } from '../../../hooks';
import { useRoleTreeViewModeContext } from '../../../providers';
import { EntityStructureNodeMenuData } from '../../../types';
import { Motion } from '../../common/Motion';
import { EntityStructureNodeMenu } from './EntityStructureNodeMenu.component';

interface EntityStructureNodeControlProps {
  businessType: Exclude<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  sx?: BoxProps['sx'];
  onSelect: (data: EntityStructureNodeMenuData) => void;
}

export const EntityStructureNodeControl = ({ businessType, sx, onSelect }: EntityStructureNodeControlProps) => {
  const { anchorEl, handleClick, handleClose, open } = useMenu();
  const { isTreeView } = useRoleTreeViewModeContext();
  return (
    <>
      {isTreeView ? (
        <Box onClick={handleClick} sx={{ fontSize: 30, borderRadius: '100%', cursor: 'pointer', ...sx }}>
          <Motion value={45} type={'rotate'} animate={open}>
            <AddCircleOutline
              color={open ? 'warning' : 'primary'}
              fontSize={'inherit'}
              sx={{ bgcolor: 'white', borderRadius: '100%' }}
            />
          </Motion>
        </Box>
      ) : (
        <IconButton
          onClick={handleClick}
          size={'small'}
          sx={{
            backgroundColor: 'success.lighter',
            color: 'success.main',
            borderRadius: 1,
            ':hover': {
              backgroundColor: 'success.main',
              color: 'common.white',
            },
            ...sx,
          }}
        >
          <Add />
        </IconButton>
      )}
      <EntityStructureNodeMenu type={businessType} anchorEl={anchorEl} onClose={handleClose} onSelect={onSelect} />
    </>
  );
};
