import { DeleteDialog, NodeControl } from '@/components';
import { Node } from '@/components/common/Node/Node.component';
import { NodeData } from '@/types';
import { NodifiEnumKindsBusiness } from '@/types/enums';
import { Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { Handle, HandleType, NodeProps, Position } from 'reactflow';

export const RoleTreeNode = (props: NodeProps<NodeData>) => {
  const [open, setOpen] = useState(false);

  const handleProps = useCallback((type: HandleType, position: Position) => {
    return {
      type,
      position,
      isConnectable: false,
      style: { background: 'none', border: 'none' },
    };
  }, []);

  return (
    <>
      <DeleteDialog
        onDelete={() => console.log('delete')}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Node?'}
      >
        <Stack spacing={2}>
          <Typography>
            Are you sure you want to delete $entityName from the structure? Any child nodes will also be unlinked from
            the tree.
          </Typography>

          <Typography>
            This action cannot be undone, however the entity details are not deleted and can be re-added under the
            select existing option when adding an entity.
          </Typography>
        </Stack>
      </DeleteDialog>

      <Node
        {...props}
        roleTreeNode
        onClickDelete={(nodeId: string) => {
          console.log('delete', nodeId);
          setOpen(true);
        }}
        primary={props.data.primaryBorrower}
        renderTopHandle={<Handle {...handleProps('target', Position.Top)} />}
        renderBottomHandle={<Handle {...handleProps('source', Position.Bottom)} />}
        renderControl={
          (props.data.kindId === NodifiEnumKindsBusiness.Trust ||
            props.data.kindId === NodifiEnumKindsBusiness.Company ||
            props.data.kindId === NodifiEnumKindsBusiness.Partnership) && (
            <NodeControl
              nodeId={props.data.nodeId}
              type={props.data.kindId}
              sx={{
                position: 'absolute',
                left: '50%',
                transform: 'translateX(-50%)',
                bottom: -42,
              }}
            />
          )
        }
      />
    </>
  );
};
