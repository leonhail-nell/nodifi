import { Motion, NodeMenu } from '@/components';
import { useMenu } from '@/hooks';
import { TypeOfNodifiEnumKindsBusiness } from '@/types/enums';
import AddCircleOutline from '@mui/icons-material/AddCircleOutline';
import { Box, BoxProps } from '@mui/material';

export interface NodeControlProps {
  type: Exclude<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  nodeId: string;
  sx: BoxProps['sx'];
}

export const NodeControl = ({ type, nodeId, sx }: NodeControlProps) => {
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

      <NodeMenu nodeId={nodeId} type={type} anchorEl={anchorEl} onClose={handleClose} />
    </>
  );
};
